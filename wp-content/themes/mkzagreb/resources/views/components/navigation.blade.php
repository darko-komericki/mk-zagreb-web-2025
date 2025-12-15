@props([
  'variant' => 'dark',
  'scrollVariant' => null,
  'items' => null,
  'static' => false,
])

@php
  $variantClass = match($variant) {
    'dark' => 'nav--dark',
    'light' => 'nav--light',
    'transparent' => 'nav--transparent',
    default => 'nav--dark',
  };

  $scrollVariantClass = $scrollVariant ? match($scrollVariant) {
    'dark' => 'nav--dark',
    'light' => 'nav--light',
    'transparent' => 'nav--transparent',
    default => null,
  } : null;

  $logoVariant = match($variant) {
    'dark' => 'negative',
    'light' => 'positive',
    'transparent' => 'negative',
    default => 'negative',
  };

  $staticClass = $static ? 'nav--static' : '';
  $hasScrollVariant = $scrollVariant && $scrollVariant !== $variant;
@endphp

<nav
  x-data="{
    open: false,
    scrolled: false,
    init() {
      window.addEventListener('scroll', () => this.handleScroll(), { passive: true });
      this.handleScroll();
    },
    handleScroll() {
      this.scrolled = window.scrollY > 200;
    }
  }"
  @if($hasScrollVariant)
    :class="scrolled ? '{{ $scrollVariantClass }}' : '{{ $variantClass }}'"
    {{ $attributes->merge(['class' => "nav $staticClass"]) }}
  @else
    {{ $attributes->merge(['class' => "nav $variantClass $staticClass"]) }}
  @endif
>
  <div class="nav__container">
    <div class="nav__inner">
      {{-- Logo --}}
      <a href="{{ home_url('/') }}" class="nav__logo">
        <x-logo variant="{{ $logoVariant }}" class="h-8 w-auto" />
      </a>

      {{-- Desktop Menu --}}
      <div class="nav__menu">
        @if($items)
          <ul class="nav__menu-list">
            @foreach($items as $item)
              <li class="menu-item"><a href="{{ $item['url'] ?? '#' }}">{{ $item['label'] }}</a></li>
            @endforeach
          </ul>
        @else
          {!! wp_nav_menu([
            'theme_location' => 'primary_navigation',
            'menu_class' => 'nav__menu-list',
            'echo' => false,
            'container' => false,
            'items_wrap' => '<ul class="%2$s">%3$s</ul>',
            'fallback_cb' => false,
          ]) !!}
        @endif
        @if (has_nav_menu('action_navigation'))
          {!! wp_nav_menu([
            'theme_location' => 'action_navigation',
            'menu_class' => 'nav__action-list',
            'echo' => false,
            'container' => false,
            'items_wrap' => '<ul class="%2$s">%3$s</ul>',
            'fallback_cb' => false,
            'depth' => 1,
          ]) !!}
        @endif
      </div>

      {{-- Mobile Menu Button --}}
      <button
        type="button"
        class="nav__toggle"
        @click="open = !open"
        :aria-expanded="open"
        aria-label="{{ __('Otvori izbornik', THEME_TEXT_DOMAIN) }}"
      >
        <div class="nav__toggle-icon">
          <span
            class="nav__toggle-bar"
            :class="open ? 'rotate-45 translate-y-[9px]' : ''"
          ></span>
          <span
            class="nav__toggle-bar"
            :class="open ? 'opacity-0 scale-x-0' : ''"
          ></span>
          <span
            class="nav__toggle-bar"
            :class="open ? '-rotate-45 -translate-y-[9px]' : ''"
          ></span>
        </div>
      </button>
    </div>
  </div>

  {{-- Mobile Menu Panel --}}
  <div class="nav__mobile" :class="open ? 'max-h-96' : 'max-h-0'">
    <div class="nav__mobile-inner">
      @if($items)
        <ul class="nav__mobile-list">
          @foreach($items as $item)
            <li class="menu-item"><a href="{{ $item['url'] ?? '#' }}">{{ $item['label'] }}</a></li>
          @endforeach
        </ul>
      @else
        {!! wp_nav_menu([
          'theme_location' => 'primary_navigation',
          'menu_class' => 'nav__mobile-list',
          'echo' => false,
          'container' => false,
          'items_wrap' => '<ul class="%2$s">%3$s</ul>',
          'fallback_cb' => false,
        ]) !!}
      @endif
      @if (has_nav_menu('action_navigation'))
        <div class="nav__mobile-cta">
          {!! wp_nav_menu([
            'theme_location' => 'action_navigation',
            'menu_class' => 'nav__action-list nav__action-list--mobile',
            'echo' => false,
            'container' => false,
            'items_wrap' => '<ul class="%2$s">%3$s</ul>',
            'fallback_cb' => false,
            'depth' => 1,
          ]) !!}
        </div>
      @endif
    </div>
  </div>
</nav>
