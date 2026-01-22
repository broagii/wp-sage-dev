<div class="filter-navigation cursor-pointer">
  <x-actors></x-actors>
  @include('partials.divider')
  <x-genres></x-genres>
  <x-keywords></x-keywords>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const filterNav = document.querySelector('.filter-navigation');
    const scrollViews = filterNav.querySelectorAll('.x-scroll-view');

    scrollViews.forEach(function(scrollView) {
      const prevButton = scrollView.querySelector('.x-scroll-view__arrow--prev');
      const nextButton = scrollView.querySelector('.x-scroll-view__arrow--next');

      const scrollContainer = scrollView.querySelector('.x-scroll-view__scroller');
      
      let isDown = false;
      let startX;
      let scrollLeft;

    const scrollWidth = 400;

    
    scrollContainer.addEventListener('mousedown', (e) => {
      isDown = true;
      startX = e.pageX - scrollContainer.offsetLeft;
      scrollLeft = scrollContainer.scrollLeft;
      scrollContainer.classList.add('active');
    });
    
    scrollContainer.addEventListener('mouseleave', () => {
      isDown = false;
      scrollContainer.classList.remove('active');
    });
    
    scrollContainer.addEventListener('mouseup', () => {
      isDown = false;
      scrollContainer.classList.remove('active');
    });
    
    scrollContainer.addEventListener('mousemove', (e) => {
      if (!isDown) return;
      e.preventDefault();
      const x = e.pageX - scrollContainer.offsetLeft;
      const walk = (x - startX) * 2;
      scrollContainer.scrollLeft = scrollLeft - walk;
    });
    
    prevButton.addEventListener('click', () => {
      scrollContainer.scrollBy({
        left: -scrollWidth,
        behavior: 'smooth'
      });
    });
    
    nextButton.addEventListener('click', () => {
      scrollContainer.scrollBy({
        left: scrollWidth,
        behavior: 'smooth'
      });
    });
    });
  });
</script>