@props([
  'title' => '',
  'icon' => null,
  'variant' => 'default',
])

@php
  $variantClasses = match($variant) {
    'primary' => 'info-card--primary',
    'navy' => 'info-card--navy',
    'gold' => 'info-card--gold',
    default => 'info-card--default',
  };
@endphp

<div {{ $attributes->merge(['class' => "info-card $variantClasses"]) }}>
  @if($title)
    <div class="info-card__header">
      @if($icon)
        <span class="info-card__icon">{!! $icon !!}</span>
      @endif
      <h3 class="info-card__title">{{ $title }}</h3>
    </div>
  @endif
  <div class="info-card__content">
    {{ $slot }}
  </div>
</div>
