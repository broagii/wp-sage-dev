<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Actor;
use App\Models\Genre;
use App\Models\Keyword;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HomeController
{
    public function index(Request $request)
    {
        $perPage = 24;
        $page = (int) request()->get('page', 1);

        $f = $request->get('f');
        $actor = Actor::where('slug', $f)->with('trans')->first();
        $genre = Genre::where('slug', $f)->with('trans')->first();
        $keyword = Keyword::where('slug', $f)->with('trans')->first();

        $query = Movie::query();

        if ($actor) {
            $query->whereHas('actors', function ($query) use ($actor) {
                $query->where('actor_id', $actor->id);
            });
        }

        if ($genre) {
            $query->whereHas('genres', function ($query) use ($genre) {
                $query->where('genre_id', $genre->id);
            });
        }

        if ($keyword) {
            $query->whereHas('keywords', function ($query) use ($keyword) {
                $query->where('keyword_id', $keyword->id);
            });
        }

        $movies = $query->latest()->with([
            'trans',
            'genres.trans',
            'countries.trans',
            'actors.trans',
            'keywords.trans',
            'images',
            'source'
        ])->skip(($page - 1) * $perPage)
        ->take($perPage)
        ->get();
        if ($request->ajax()) {
            return view('partials.video-cards', [
                'movies' => $movies
            ])->render();
        }

        
        return view('index', [
            'movies' => $movies,
            'actor' => $actor,
            'genre' => $genre,
            'keyword' => $keyword
        ]);
    }

    public function loadVideo($id)
    {

        $movie = Movie::where('id', $id)->with([
            'trans',
            'genres.trans',
            'countries.trans',
            'actors.trans',
            'keywords.trans',
            'images',
            'source'
        ])->first();
        return view('partials.video-player', [
            'movie' => $movie
        ])->render();
    }


    public function import()
    {
        try {
            $page = 1;
            $perPage = 100;
            $response = Http::timeout(30)->get("https://topxx.vip/api/v1/movies/latest?page={$page}&per_page={$perPage}");

            if (!$response->successful()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed to fetch data from API'
                ]);
            }

            $data = $response->json();

            if ($data['status'] !== 'success' || empty($data['data'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No data found for page {$this->page}'
                ]);
            }

            foreach ($data['data'] as $movieData) {
                $this->importMovie($movieData);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully imported page {$this->page}'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    protected function importMovie(array $movieData)
    {
        DB::beginTransaction();
        
        try {
            // 1. Insert/Update Movie
            $movie = DB::table('movies')->updateOrInsert(
                ['code' => $movieData['code']],
                [
                    'duration' => $movieData['duration'] ?? null,
                    'quality' => $movieData['quality'] ?? null,
                    'thumbnail' => $movieData['thumbnail'] ?? null,
                    'publish_at' => $movieData['publish_at'] ?? null,
                    'updated_at' => $movieData['updated_at'] ?? now(),
                    'created_at' => DB::raw('COALESCE(created_at, NOW())')
                ]
            );

            $movieId = DB::table('movies')->where('code', $movieData['code'])->value('id');

            // 2. Import Translations
            if (!empty($movieData['trans'])) {
                foreach ($movieData['trans'] as $trans) {
                    DB::table('movie_trans')->updateOrInsert(
                        [
                            'movie_id' => $movieId,
                            'locale' => $trans['locale']
                        ],
                        [
                            'title' => $trans['title'] ?? null,
                            'slug' => $trans['slug'] ?? null,
                            'content' => $trans['content'] ?? null,
                            'description' => $trans['description'] ?? null,
                            'seo_title' => $trans['seo_title'] ?? null,
                            'seo_description' => $trans['seo_description'] ?? null,
                            'seo_keywords' => $trans['seo_keywords'] ?? null,
                            'updated_at' => $trans['updated_at'] ?? now()
                        ]
                    );
                }
            }

            // 3. Import Genres (và relations)
            if (!empty($movieData['genres'])) {
                foreach ($movieData['genres'] as $genreData) {
                    $genreId = $this->importGenre($genreData);
                    
                    // Link movie to genre
                    DB::table('movie_genre')->updateOrInsert([
                        'movie_id' => $movieId,
                        'genre_id' => $genreId
                    ]);
                }
            }

            // 4. Import Countries (và relations)
            if (!empty($movieData['countries'])) {
                foreach ($movieData['countries'] as $countryData) {
                    $countryId = $this->importCountry($countryData);
                    
                    // Link movie to country
                    DB::table('movie_country')->updateOrInsert([
                        'movie_id' => $movieId,
                        'country_id' => $countryId
                    ]);
                }
            }

            // 5. Import Actors (và relations)
            if (!empty($movieData['actors'])) {
                foreach ($movieData['actors'] as $actorData) {
                    $actorId = $this->importActor($actorData);
                    
                    // Link movie to actor
                    DB::table('movie_actor')->updateOrInsert([
                        'movie_id' => $movieId,
                        'actor_id' => $actorId
                    ]);
                }
            }

            // 6. Import Keywords (và relations)
            if (!empty($movieData['keywords'])) {
                foreach ($movieData['keywords'] as $keywordData) {
                    $keywordId = $this->importKeyword($keywordData);
                    
                    // Link movie to keyword
                    DB::table('movie_keyword')->updateOrInsert([
                        'movie_id' => $movieId,
                        'keyword_id' => $keywordId
                    ]);
                }
            }

            // 7. Import Images
            if (!empty($movieData['images'])) {
                // Xóa images cũ
                DB::table('movie_images')->where('movie_id', $movieId)->delete();
                
                foreach ($movieData['images'] as $image) {
                    DB::table('movie_images')->insert([
                        'movie_id' => $movieId,
                        'path' => $image['path'] ?? null
                    ]);
                }
            }

            // 8. Import Sources
            if (!empty($movieData['sources'])) {
                // Xóa sources cũ
                DB::table('movie_sources')->where('movie_id', $movieId)->delete();
                
                foreach ($movieData['sources'] as $source) {
                    DB::table('movie_sources')->insert([
                        'movie_id' => $movieId,
                        'link' => $source['link'] ?? null,
                        'type' => $source['type'] ?? null,
                        'updated_at' => $source['updated_at'] ?? now()
                    ]);
                }
            }

            DB::commit();
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error importing movie {$movieData['code']}: " . $e->getMessage());
            throw $e;
        }
    }

    protected function importGenre(array $genreData)
    {
        // Insert/Update Genre
        $name = !empty($genreData['trans']) && !empty($genreData['trans'][0]['name'])
            ? $genreData['trans'][0]['name']
            : uniqid();
        $slug = Str::slug($name);
        DB::table('genres')->updateOrInsert(
            ['slug' => $slug],
            [
                'code' => $genreData['code'],
                'thumbnail' => $genreData['thumbnail'] ?? null,
                'updated_at' => $genreData['updated_at'] ?? now()
            ]
        );

        $genreId = DB::table('genres')->where('slug', $slug)->value('id');

        // Import translations
        if (!empty($genreData['trans'])) {
            foreach ($genreData['trans'] as $trans) {
                DB::table('genre_trans')->updateOrInsert(
                    [
                        'genre_id' => $genreId,
                        'locale' => $trans['locale']
                    ],
                    [
                        'name' => $trans['name'] ?? null,
                        'description' => $trans['description'] ?? null,
                        'seo_title' => $trans['seo_title'] ?? null,
                        'seo_description' => $trans['seo_description'] ?? null,
                        'seo_keywords' => $trans['seo_keywords'] ?? null,
                        'updated_at' => $trans['updated_at'] ?? now()
                    ]
                );
            }
        }

        return $genreId;
    }

    protected function importCountry(array $countryData)
    {
        // Insert/Update Country
        DB::table('countries')->updateOrInsert(
            ['code' => $countryData['code']],
            [
                'flag' => $countryData['flag'] ?? null,
                'updated_at' => $countryData['updated_at'] ?? now()
            ]
        );

        $countryId = DB::table('countries')->where('code', $countryData['code'])->value('id');

        // Import translations
        if (!empty($countryData['trans'])) {
            foreach ($countryData['trans'] as $trans) {
                DB::table('country_trans')->updateOrInsert(
                    [
                        'country_id' => $countryId,
                        'locale' => $trans['locale']
                    ],
                    [
                        'name' => $trans['name'] ?? null,
                        'slug' => $trans['slug'] ?? null,
                        'description' => $trans['description'] ?? null,
                        'seo_title' => $trans['seo_title'] ?? null,
                        'seo_description' => $trans['seo_description'] ?? null,
                        'seo_keywords' => $trans['seo_keywords'] ?? null,
                        'updated_at' => $trans['updated_at'] ?? now()
                    ]
                );
            }
        }

        return $countryId;
    }

    protected function importActor(array $actorData)
    {
        $name = !empty($actorData['trans']) && !empty($actorData['trans'][0]['name'])
            ? $actorData['trans'][0]['name']
            : uniqid();
        $slug = Str::slug($name);

        // Insert/Update Actor
        DB::table('actors')->updateOrInsert(
            ['slug' => $slug],
            [
                'gender' => $actorData['gender'] ?? null,
                'avatar' => $actorData['avatar'] ?? null,
                'birth_date' => $actorData['birth_date'] ?? null,
                'status' => $actorData['status'] ?? 'active',
                'updated_at' => $actorData['updated_at'] ?? now()
            ]
        );

        $actorId = DB::table('actors')->where('slug', $slug)->value('id');

        // Import translations
        if (!empty($actorData['trans'])) {
            foreach ($actorData['trans'] as $trans) {
                DB::table('actor_trans')->updateOrInsert(
                    [
                        'actor_id' => $actorId,
                        'locale' => $trans['locale']
                    ],
                    [
                        'name' => $trans['name'] ?? null,
                        'biography' => $trans['biography'] ?? null,
                        'seo_title' => $trans['seo_title'] ?? null,
                        'seo_description' => $trans['seo_description'] ?? null,
                        'seo_keywords' => $trans['seo_keywords'] ?? null
                    ]
                );
            }
        }

        return $actorId;
    }

    protected function importKeyword(array $keywordData)
    {
        // Insert/Update Keyword
        $name = !empty($keywordData['trans']) && !empty($keywordData['trans'][0]['name'])
            ? $keywordData['trans'][0]['name']
            : uniqid();
        $slug = Str::slug($name);
        DB::table('keywords')->updateOrInsert(
            ['slug' => $slug],
            [
                'code' => $keywordData['code'],
                'status' => $keywordData['status'] ?? 'active',
                'updated_at' => $keywordData['updated_at'] ?? now()
            ]
        );

        $keywordId = DB::table('keywords')->where('slug', $slug)->value('id');

        // Import translations
        if (!empty($keywordData['trans'])) {
            foreach ($keywordData['trans'] as $trans) {
                DB::table('keyword_trans')->updateOrInsert(
                    [
                        'keyword_id' => $keywordId,
                        'locale' => $trans['locale']
                    ],
                    [
                        'name' => $trans['name'] ?? null,
                        'slug' => $trans['slug'] ?? null,
                        'description' => $trans['description'] ?? null
                    ]
                );
            }
        }

        return $keywordId;
    }

}
