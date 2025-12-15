<div class="flex flex-wrap items-center gap-(--spacing-sm) font-inter text-sm text-charcoal-500">
  <time class="dt-published" datetime="{{ get_post_time('c', true) }}">
    {{ get_the_date() }}
  </time>

  <span class="text-charcoal-300">•</span>

  <p class="flex items-center gap-(--spacing-2xs)">
    <span>{{ __('Autor:', 'sage') }}</span>
    <a href="{{ get_author_posts_url(get_the_author_meta('ID')) }}" class="p-author h-card text-primary-600 hover:text-primary-700 transition-colors">
      {{ get_the_author() }}
    </a>
  </p>

  @if ($categories = get_the_category())
    <span class="text-charcoal-300">•</span>
    <div class="flex flex-wrap gap-(--spacing-2xs)">
      @foreach ($categories as $category)
        <a href="{{ get_category_link($category) }}" class="text-charcoal-600 hover:text-primary-600 transition-colors">
          {{ $category->name }}@if (!$loop->last),@endif
        </a>
      @endforeach
    </div>
  @endif
</div>
