@props([
  'title' => 'Welcome',
  'subtitle' => null,
  'ctaText' => null,
  'ctaUrl' => '#',
  'ctaVariant' => 'action',
  'image' => null,
  'imageId' => null,
  'imageCaption' => null,
  'overlay' => 'dark',
  'align' => 'center',
  'height' => 'screen',
  'showScroll' => true,
])

@php
  $heightClass = match($height) {
    'screen' => 'hero--screen',
    'large' => 'hero--large',
    'medium' => 'hero--medium',
    'small' => 'hero--small',
    default => 'hero--screen',
  };

  $overlayClass = match($overlay) {
    'dark' => 'hero__overlay--dark',
    'darker' => 'hero__overlay--darker',
    'light' => 'hero__overlay--light',
    'gradient' => 'hero__overlay--gradient',
    'none' => '',
    default => 'hero__overlay--dark',
  };

  $alignClass = match($align) {
    'left' => 'hero__content--left',
    'center' => 'hero__content--center',
    'right' => 'hero__content--right',
    default => 'hero__content--center',
  };
@endphp

<section
  x-data="{
    shown: false,
    imageLoaded: {{ $image ? 'false' : 'true' }},
    init() {
      this.checkImage()
      window.addEventListener('pageshow', (e) => {
        if (e.persisted) {
          this.reset()
        }
      })
    },
    checkImage() {
      const img = this.$el.querySelector('.hero__image')
      if (!img || img.complete) {
        this.imageLoaded = true
        this.show()
      }
    },
    reset() {
      this.shown = false
      this.$nextTick(() => {
        this.imageLoaded = true
        this.show()
      })
    },
    show() {
      if (this.imageLoaded) {
        setTimeout(() => this.shown = true, 100)
      }
    },
    onImageLoad() {
      this.imageLoaded = true
      this.show()
    }
  }"
  {{ $attributes->merge(['class' => "hero $heightClass"]) }}
>
  {{-- Background Image --}}
  @if($image)
    <div
      class="hero__background"
      x-cloak
      x-show="shown"
      x-transition:enter="transition ease-out duration-1000"
      x-transition:enter-start="opacity-0 scale-105"
      x-transition:enter-end="opacity-100 scale-100"
    >
      @if($imageId)
        {!! wp_get_attachment_image($imageId, 'full', false, [
          'class' => 'hero__image',
          'fetchpriority' => 'high',
          'decoding' => 'async',
          'sizes' => '100vw',
          'x-on:load' => 'onImageLoad()',
        ]) !!}
      @else
        <img
          src="{{ $image }}"
          alt=""
          class="hero__image"
          fetchpriority="high"
          decoding="async"
          @load="onImageLoad()"
        >
      @endif
      @if($imageCaption)
        <span class="hero__caption">{!! $imageCaption !!}</span>
      @endif
    </div>
  @endif

  {{-- Overlay --}}
  @if($overlay !== 'none')
    <div class="hero__overlay {{ $overlayClass }}"></div>
  @endif

  {{-- Content --}}
  <div class="hero__content {{ $alignClass }}">
    <h1
      class="hero__title"
      x-cloak
      x-show="shown"
      x-transition:enter="transition ease-out duration-700 delay-200"
      x-transition:enter-start="opacity-0 translate-y-8"
      x-transition:enter-end="opacity-100 translate-y-0"
      style="transition-delay: 200ms"
    >{!! $title !!}</h1>

    @if($subtitle)
      <p
        class="hero__subtitle"
        x-cloak
        x-show="shown"
        x-transition:enter="transition ease-out duration-700"
        x-transition:enter-start="opacity-0 translate-y-8"
        x-transition:enter-end="opacity-100 translate-y-0"
        style="transition-delay: 400ms"
      >{{ $subtitle }}</p>
    @endif

    @if($ctaText)
      <div
        class="hero__cta {{ $align === 'center' ? 'hero__cta--center' : '' }}"
        x-cloak
        x-show="shown"
        x-transition:enter="transition ease-out duration-700"
        x-transition:enter-start="opacity-0 translate-y-8"
        x-transition:enter-end="opacity-100 translate-y-0"
        style="transition-delay: 600ms"
      >
        <a href="{{ $ctaUrl }}" class="btn btn-base btn-{{ $ctaVariant }}">
          {{ $ctaText }}
        </a>
        {{ $slot }}
      </div>
    @else
      <div
        x-cloak
        x-show="shown"
        x-transition:enter="transition ease-out duration-700"
        x-transition:enter-start="opacity-0 translate-y-8"
        x-transition:enter-end="opacity-100 translate-y-0"
        style="transition-delay: 600ms"
      >
        {{ $slot }}
      </div>
    @endif
  </div>

  {{-- Scroll indicator --}}
  @if($showScroll)
    <div
      class="hero__scroll"
      x-cloak
      x-show="shown"
      x-transition:enter="transition ease-out duration-500"
      x-transition:enter-start="opacity-0"
      x-transition:enter-end="opacity-100"
      style="transition-delay: 1000ms"
    >
      <svg class="hero__scroll-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
      </svg>
    </div>
  @endif
</section>
