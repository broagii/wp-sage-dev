<video-card class="video-wrapper core-page__unit-column" style="margin-top: 55px" data-images="{{json_encode($movie->images)}}" data-code="{{ $movie->code }}" data-source="{{ $movie->source?->link }}" data-id="{{ $movie->id }}">
  <div class="relative">
    <div class="UnitFrame group VideoTile">
      <div class="UnitFrame__media relative rounded-lg overflow-hidden" style="padding-bottom: 56.25%">
        <a class="absolute inset-0"><img class="rounded-lg object-cover w-full h-full" alt="{{ $movie->trans?->title }}" src="{{ $movie->thumbnail }}" loading="lazy"></a>
      </div>
      <div class="flex p-3 sm:px-0 [@media(min-aspect-ratio:1/1)]:px-0" data-testid="unit-info">
        <a class="x-avatar x-avatar--size-sm mr-3 shrink-0" data-testid="unit-avatar" href="/FamilyXXX">
          <img alt="Family XXX" src="{{ $movie->thumbnail }}" loading="lazy">
        </a>
        <div class="flex flex-col justify-center overflow-hidden grow">
          <div class="whitespace-nowrap overflow-hidden text-ellipsis tw-text-body-14">{!! $movie->actors->first()?->trans?->name !!}</div>
          <div data-testid="unit-title" class="mt-0.5 whitespace-nowrap overflow-hidden text-ellipsis tw-text-body-14">{!! $movie->trans?->title !!}</div>
          <div class="flex mt-2 gap-x-3 text-body-secondary tw-text-body-12">
            <span>371K</span>
            <span>1d</span>
            <svg width="16" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" viewBox="0 0 16 16" fill="currentColor" class="w-[var(--SvgIcon-size,var(--x-icon-size-m))] h-[var(--SvgIcon-size,var(--x-icon-size-m))] [--SvgIcon-size:12px] -mr-1 self-center">
              <g>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M0.166992 5.77301C0.166992 2.89601 2.21999 0.833008 4.88499 0.833008C6.17499 0.833008 7.25399 1.32801 8.00199 2.11101C8.75599 1.32501 9.82799 0.833008 11.115 0.833008C13.789 0.833008 15.833 2.89701 15.833 5.77301C15.833 7.44501 15.12 9.06601 13.917 10.578C12.714 12.089 11.001 13.517 8.94299 14.819L8.93899 14.821C8.81799 14.896 8.67299 14.977 8.52499 15.041C8.38699 15.101 8.19799 15.167 7.99999 15.167C7.80499 15.167 7.61499 15.099 7.48099 15.041C7.33399 14.978 7.18999 14.898 7.06799 14.825L7.05799 14.819C4.99899 13.517 3.28599 12.089 2.08299 10.578C0.879992 9.06601 0.166992 7.44501 0.166992 5.77301ZM4.88499 1.83301C2.80299 1.83301 1.16699 3.41801 1.16699 5.77301C1.16699 7.15101 1.75399 8.55901 2.86499 9.95501C3.97599 11.35 5.58999 12.708 7.58699 13.97C7.68899 14.031 7.78899 14.085 7.87699 14.123C7.94999 14.154 7.98899 14.163 7.99999 14.166H8.00199C8.01099 14.164 8.05199 14.156 8.12899 14.123C8.21599 14.086 8.31399 14.032 8.40999 13.972C10.408 12.709 12.024 11.351 13.135 9.95501C14.246 8.55901 14.833 7.15101 14.833 5.77301C14.833 3.41701 13.205 1.83301 11.115 1.83301C9.89899 1.83301 8.97099 2.38001 8.41099 3.18601L7.99799 3.78201L7.58799 3.18401C7.04299 2.38801 6.10899 1.83301 4.88499 1.83301Z"></path>
              </g>
            </svg>
            <span>2K</span>
            <!---->
          </div>
        </div>
        </a>
      </div>
    </div>
  </div>
</video-card>
  