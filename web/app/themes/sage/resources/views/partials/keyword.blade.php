<div class="flex flex-col gap-6 relative">
  <div class="content-container">
    <div class="flex flex-col sm:min-w-[360px] sm:max-w-[576px] items-center text-center sm:text-left gap-6">
      <div class="px-3 sm:px-0 flex gap-4 items-center sm:items-start w-full">
        <a href="" class="relative z-0 flex justify-center items-center grow-0 shrink-0 overflow-hidden w-[160px] h-[160px] [--SvgIcon-size:var(--Avatar-icon-size,32px)] text-title-20 rounded-full before:absolute before:inset-0 before:z-1 before:rounded-inherit before:content-empty before:border before:border-solid before:border-overlay-10 Details__Train__Item__Avatar bg-surface-10">
                <div class="w-full h-full flex items-center justify-center text-[60px]">
                  {{ \App\Helper\StringHelper::slugInitials($keyword->trans->name) }}
                </div>
              </a>
              <div class="Details__Train__Item__Info">
                <div></div>
                <div class="Details__Train__Item__Info__wrapper flex flex-col">
                  <a href="" class="line-clamp-2 tw-text-headline-28 flex items-center gap-2">{{ $keyword->trans->name }}</a>
                  <div class="tw-text-body-14 tw-text-body-secondary"><span class="uppercase text-body">9K</span> Followers </div>
                </div>
              </div>
      </div>
    </div>
  </div>
</div>