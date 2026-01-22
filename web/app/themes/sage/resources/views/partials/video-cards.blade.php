@foreach ($movies as $movie)
    <x-video-card :movie="$movie" />
@endforeach