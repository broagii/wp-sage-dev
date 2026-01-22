(function () {
  class Sidebar {
    constructor(el) {
      this.el = el;
      this.enter = this.enter.bind(this);
      this.leave = this.leave.bind(this);
      this.init();
    }

    init() {
      this.el.addEventListener('mouseenter', this.enter);
      this.el.addEventListener('mouseleave', this.leave);
    }

    enter() {
      this.el.classList.add('sidebar--expanded');
    }

    leave() {
      this.el.classList.remove('sidebar--expanded');
    }
  }

  function init() {
    document
      .querySelectorAll('aside.sidebar')
      .forEach(el => {
        if (!el.__sidebar) {
          el.__sidebar = new Sidebar(el);
        }
      });
  }

  document.addEventListener('DOMContentLoaded', init);
})();