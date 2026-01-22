
let page = 1;
let loading = false;
let ended = false;

const loadingEl = document.getElementById('loading');
const list = document.getElementById('units-grid');


window.addEventListener('scroll', async () => {
  if (loading || ended) return;

  const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
  const windowHeight = window.innerHeight;
  const docHeight = document.documentElement.scrollHeight;

  if (scrollTop + windowHeight < docHeight - 150) return;

  loading = true;
  loadingEl.classList.toggle('hidden', true);
  page++;

  try {
    const params = new URLSearchParams(window.location.search);
    params.set('page', page);

    const res = await fetch(`/?${params.toString()}`, {
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'text/html'
      }
    });

    const html = await res.text();

    if (!html.trim()) {
      ended = true;
      window.removeEventListener('scroll', arguments.callee);
      return;
    }

    list.insertAdjacentHTML('beforeend', html);
  } catch (err) {
    console.error(err);
  } finally {
    loading = false;
    loadingEl.classList.toggle('hidden', false);
  }
});

class Movie extends HTMLElement {
  deltaTime = 0;

  interval = null;

  state = 'idle';

  iframeEl = null;

  playerEl = null;

  images = [];

  activeImage = 0;

  constructor() {
    super();
    this.images = JSON.parse(this.dataset.images);
  }

  connectedCallback() {
    this.addEventListener('mousemove', () => {
      if (this.state !== 'idle') return;

       const UnitFrame = this.querySelector('.UnitFrame');
       const img = UnitFrame.querySelector('img');
      this.interval = setInterval(() => {
        this.deltaTime += 1;
        this.activeImage++;
        if (this.activeImage >= this.images.length) {
          this.activeImage = 0;
        }
        img.src = this.images[this.activeImage].path;
      }, 1000);
      this.state = 'hover';
    });

    this.addEventListener('mouseleave', () => {
      clearInterval(this.interval);
      this.interval = null;
      this.activeImage = 0;
      this.deltaTime = 0;
      this.state = 'idle';
      this.stop();
    });

    const UnitFrame = this.querySelector('.UnitFrame');
    UnitFrame.addEventListener('click', () => {
      const list = this.parentElement;
      const index = Array.from(list.children).indexOf(this);

      const itemPerRow = window.innerWidth > 1280 ? 4 : window.innerWidth > 960 ? 3 : window.innerWidth > 600 ? 2 : 1;

      const currentRow = Math.floor(index / itemPerRow);
      const startRow = currentRow * itemPerRow;
      const endRow = startRow + itemPerRow;
      const itemIndexInRow = index % itemPerRow;

      const videoCards = document.querySelectorAll('video-card');
      videoCards.forEach((videoCard) => {
        const cardIndex = Array.from(list.children).indexOf(videoCard);
        if (cardIndex >= startRow && cardIndex < endRow) {
          console.log(2)
          videoCard.style.marginTop = '550px';
        } else {
          console.log(1)
          videoCard.style.marginTop = '55px';
        }
        if (videoCard.playerEl) {
          videoCard.playerEl.remove();
        }
      });
      this.renderPlayerHTML(itemIndexInRow);
      this.state = 'fullscreen';
    });
  }

  play() {
    if (this.iframeEl) return;

    const source = this.dataset.source;
    if (!source) return;

    const iframe = document.createElement('iframe');
    iframe.src = source;
    iframe.allow =
      'autoplay; encrypted-media; picture-in-picture';
    iframe.allowFullscreen = true;
    iframe.loading = 'lazy';
    iframe.referrerPolicy = 'no-referrer';

    iframe.className = 'video-card__embed';

    Object.assign(iframe.style, {
      position: 'absolute',
      inset: 0,
      width: '100%',
      height: '100%',
      border: '0',
      zIndex: 1,
      pointerEvents: 'none', // quan trọng: không phá hover
    });

    this.style.position = 'relative';

    const container = this.querySelector('.UnitFrame__media');
    container.appendChild(iframe);

    this.iframeEl = iframe;
  }

  stop() {
    if (!this.iframeEl) return;

    this.iframeEl.remove();
    this.iframeEl = null;
  }

    async renderPlayerHTML(itemIndexInRow = 0) {
    const res = await fetch(`/video/${this.dataset.id}`, {
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'text/html'
      }
    });

    const html = await res.text();

    if (!html.trim()) {
      ended = true;
      window.removeEventListener('scroll', arguments.callee);
      return;
    }

    const gap = 16;
    const offset = gap * itemIndexInRow;
    const leftOffset = this.offsetWidth * itemIndexInRow + offset;
    this.playerEl = document.createElement('div');
    this.playerEl.className = 'pb-6';
    this.playerEl.style = `
      position: absolute;
      z-index: 2;
      left: ${-leftOffset}px;
      right: 0;
      bottom: 100%;
      width: 100vw;
      height: 550px;
    `;
    this.playerEl.innerHTML = html;
    const wrap = this.querySelector('.relative');
    wrap.appendChild(this.playerEl);
  }
}

customElements.define('video-card', Movie);
