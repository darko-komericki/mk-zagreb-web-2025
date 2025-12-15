@php
  use App\Fields\AnnouncementFields;
  $announcement = AnnouncementFields::get();
@endphp

@if($announcement['enabled'] && $announcement['text'])
  <div
    x-data="{
      dismissed: false,
      dismissible: {{ $announcement['dismissible'] ? 'true' : 'false' }},
      storageKey: 'announcement_dismissed_{{ md5($announcement['text']) }}',
      scrolledEnd: false,
      init() {
        if (this.dismissible) {
          this.dismissed = localStorage.getItem(this.storageKey) === 'true'
        }
        this.$nextTick(() => {
          this.updateHeight()
          this.checkScroll()
        })
        window.addEventListener('resize', () => {
          this.updateHeight()
          this.checkScroll()
        })
      },
      updateHeight() {
        if (this.dismissed) {
          document.documentElement.style.setProperty('--announcement-bar-height', '0px')
        } else {
          document.documentElement.style.setProperty('--announcement-bar-height', this.$el.offsetHeight + 'px')
        }
      },
      checkScroll() {
        const el = this.$refs.text
        if (!el) return
        const isAtEnd = el.scrollLeft + el.clientWidth >= el.scrollWidth - 2
        this.scrolledEnd = isAtEnd
      },
      dismiss() {
        this.dismissed = true
        localStorage.setItem(this.storageKey, 'true')
        document.documentElement.style.setProperty('--announcement-bar-height', '0px')
      }
    }"
    x-show="!dismissed"
    x-cloak
    class="announcement-bar"
  >
    <div class="announcement-bar__inner">
      <div class="announcement-bar__content" :class="{ 'is-scrolled-end': scrolledEnd }">
        <p
          class="announcement-bar__text"
          x-ref="text"
          @scroll="checkScroll()"
        >
          <span class="announcement-bar__message">{{ $announcement['text'] }}</span>
          @if($announcement['ctaText'])
            <a href="{{ $announcement['ctaUrl'] }}" class="announcement-bar__cta">
              {{ $announcement['ctaText'] }}
              <svg class="announcement-bar__cta-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
              </svg>
            </a>
          @endif
        </p>
      </div>

      @if($announcement['dismissible'])
        <button
          type="button"
          class="announcement-bar__close"
          @click="dismiss()"
          aria-label="{{ __('Zatvori', THEME_TEXT_DOMAIN) }}"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      @endif
    </div>
  </div>
@endif
