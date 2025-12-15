@props([
  'post',
  'variant' => 'light',
  'showImage' => false,
])

@php
  $variantClass = match($variant) {
    'light' => 'article-card--light',
    'dark' => 'article-card--dark',
    default => 'article-card--light',
  };

  $excerpt = $post->post_excerpt ?: wp_trim_words(strip_tags($post->post_content), 20, '...');
  $thumbnail = $showImage ? get_the_post_thumbnail_url($post->ID, 'medium_large') : null;
@endphp

<article class="article-card {{ $variantClass }}">
  @if($thumbnail)
    <a href="{{ get_permalink($post) }}" class="article-card__image-link">
      <img
        src="{{ $thumbnail }}"
        alt="{{ $post->post_title }}"
        class="article-card__image"
        loading="lazy"
      >
    </a>
  @endif

  <h3 class="article-card__title">
    {{ $post->post_title }}
  </h3>

  @if($excerpt)
    <p class="article-card__excerpt">
      {{ $excerpt }}
    </p>
  @endif

  <a href="{{ get_permalink($post) }}" class="btn btn-sm btn-primary">
    {{ __('Pročitaj više', THEME_TEXT_DOMAIN) }}
  </a>
</article>
