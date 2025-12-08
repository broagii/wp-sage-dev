<div class="flex flex-col pb-3">
    <div>

        @foreach ($matches as $match)
            <div class="flex max-md:flex-wrap border-b border-b-gray-100 p-4">
                <div class="max-md:w-full max-md:items-center flex flex-col items-start justify-center">
                    <div  class="md:min-w-[220px] md:max-w-[220px] mr-[20px] flex items-center justify-start">

                        <span class="text-[13px]"><span>{!! $match->match_time->format('d/m H:i') !!}</span></span>
                    </div> <a href="#" class="text-[13px]">
                        {!! $match->competition->name !!}
                    </a>
                </div>
                <div class="max-md:w-full max-md:items-center flex-1 flex items-center justify-between">
                    <div class="flex w-full items-center gap-2">
                        <div class="flex flex-1 items-center gap-1 justify-end"><img src="{{ '/app/uploads/images/teams/' . $match->hometeam->logo }}" alt="{{ $match->hometeam->name }}" class="w-4 h-4" /><span class="truncate">{{ $match->hometeam->name }}</span></div>
                        <span class="text-[14px] font-bold text-red-500 whitespace-nowrap">{!! $match->home_scores[0] !!} - {!! $match->away_scores[0] !!}</span>
                        <div class="flex flex-1 items-center gap-1 justify-start"><img src="{{ '/app/uploads/images/teams/' . $match->awayteam->logo }}" alt="{{ $match->awayteam->name }}" class="w-4 h-4" /><span class="truncate">{{ $match->awayteam->name }}</span></div>
                    </div>
                </div>
                <div class="max-md:w-full max-md:items-center flex items-center justify-center gap-2 flex-wrap">
                    <div class="text-[12px] text-gray-500">HT {!! $match->home_scores[1] !!} - {!! $match->away_scores[1] !!}</div>
                    <div class="text-[12px] text-gray-500">RC {!! $match->home_scores[2] !!} - {!! $match->away_scores[2] !!}</div>
                    <div class="text-[12px] text-gray-500">YC {!! $match->home_scores[3] !!} - {!! $match->away_scores[3] !!}</div>
                    <div class="text-[12px] text-gray-500">C {!! $match->home_scores[4] !!} - {!! $match->away_scores[4] !!}</div>
                    <div class="text-[12px] text-gray-500">OS {!! $match->home_scores[5] !!} - {!! $match->away_scores[5] !!}</div>
                    <div class="text-[12px] text-gray-500">P {!! $match->home_scores[6] !!} - {!! $match->away_scores[6] !!}</div>

                </div>
            </div>
        @endforeach
    </div>
</div>
