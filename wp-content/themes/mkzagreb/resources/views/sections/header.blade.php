<header
  class="nav__wrapper"
  x-data="{
    visible: true,
    lastScroll: 0,
    threshold: 100,
    init() {
      window.addEventListener('scroll', () => this.handleScroll(), { passive: true });
    },
    handleScroll() {
      const currentScroll = window.scrollY;
      if (currentScroll <= this.threshold) {
        this.visible = true;
      } else if (currentScroll > this.lastScroll) {
        this.visible = false;
      } else {
        this.visible = true;
      }
      this.lastScroll = currentScroll;
    }
  }"
  :class="visible ? 'translate-y-0' : '-translate-y-full'"
>
  <x-announcement-bar />
  @if(is_page_template('template-home.blade.php'))
    <x-navigation variant="transparent" scroll-variant="dark" />
  @else
    <x-navigation variant="dark" />
  @endif
</header>
