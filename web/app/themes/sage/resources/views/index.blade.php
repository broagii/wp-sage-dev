@extends('layouts.app')


@section('content')

<div class="container">
  @include('partials.backdrop')

  @if($actor)
    @include('partials.actor', ['actor' => $actor])
  @endif

  @if($genre)
    @include('partials.genre', ['genre' => $genre])
  @endif

  @if($keyword)
    @include('partials.keyword', ['keyword' => $keyword])
  @endif


  @include('partials.filter')
  
  <div class="flex-1">
    <div class="flex flex-col relative content-container">
      <div class="flex flex-col relative">
        <div class="core-page__content">
          <div class="infinite-scroll w-full h-full">
            <div class="core-page__units-grid" id="units-grid">
              @include('partials.video-cards', ['movies' => $movies])
            </div>
            <div id="loading" class="hidden"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
</div>
  
@endsection

