<header class="relative bg-primary text-white w-full transition-all py-5">
  
  <div class="flex justify-center gap-5">
    @foreach($competitions as $competition)
    <a class="hover:text-secondary cursor-pointer transition-all inline-flex items-center gap-1">
      <img src="{{ '/app/uploads/' . $competition->logo }}" alt="{{ $competition->name }}" class="w-6 h-6" />
      {!! $competition->name !!}
    </a>
    @endforeach
  </div>

</header>
