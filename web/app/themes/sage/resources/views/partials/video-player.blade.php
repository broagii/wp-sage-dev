
  <div class="" style="max-width: calc(-515.556px + 177.778vh);min-width: calc(var(--content-viewer-sizer-min-height) * 1.7777777777777777);">
    <div class="relative" style="padding-top: 56.25%;">
      <div class="absolute inset-0">
      <div class="x-player x-player--controls-hidden bg-background/40 VideoContentPlayer overflow-hidden">
        <iframe class="w-full h-full" src="{{ $movie->source?->link }}" allow="autoplay encrypted-media picture-in-picture" allowfullscreen loading="lazy" referrerpolicy="no-referrer"></iframe>
      </div>
      </div>
    </div>
  </div>
  <div class="mt-4">
    <div class="flex items-center" style="margin-bottom: 10px;">
      <div class="tw-mask-image-[linear-gradient(to_left,transparent_0,_#000_40px)] tw-overflow-hidden tw-grow tw-pl-3 sm:tw-pl-0">
        <div class="tw-text-body whitespace-nowrap tw-text-body-16">{{ $movie->trans?->title }}</div>
      </div>
    </div>
    <div class="flex items-center pl-3 sm:pl-0">
    </div>
    <div class="relative">
      <div class="overflow-scroll tw-no-scrollbar whitespace-nowrap">
        <div class="flex whitespace-nowrap gap-2">
          @foreach($movie->actors as $actor)
            <div class="flex">
              <a href="" class="relative z-0 flex justify-center items-center grow-0 shrink-0 overflow-hidden w-[var(--Avatar-size,96px)] h-[var(--Avatar-size,96px)] [--SvgIcon-size:var(--Avatar-icon-size,32px)] text-title-20 rounded-full before:absolute before:inset-0 before:z-[1] before:rounded-inherit before:content-empty before:border before:border-solid before:border-overlay-10 Details__Train__Item__Avatar bg-surface-10">
                <img src="{{ $actor->avatar }}" alt="{{ $actor->trans->name }}" class="w-full h-full object-cover">
              </a>
              <div class="Details__Train__Item__Info">
                <div></div>
                <div class="Details__Train__Item__Info__wrapper flex flex-col">
                  <a href="" class="text-title-16 text-body-clear overflow-hidden text-ellipsis">{{ $actor->trans->name }}</a>
                  <div class="tw-text-body-12 tw-text-body-secondary">9K Followers </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>