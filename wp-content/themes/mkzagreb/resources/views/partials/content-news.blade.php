<article class="pb-(--spacing-xl) mb-(--spacing-xl) border-b border-charcoal-200 last:border-0">
  <header class="mb-(--spacing-md)">
    <h2 class="font-tektur text-xl md:text-2xl font-semibold leading-tight mb-(--spacing-sm)">
      <a href="{{ get_permalink($post) }}" class="text-charcoal-900 hover:text-primary-600 transition-colors">
        {!! get_the_title($post) !!}
      </a>
    </h2>

    <div class="font-inter text-sm text-charcoal-500 flex flex-wrap items-center gap-x-(--spacing-md) gap-y-(--spacing-xs)">
      <time datetime="{{ get_the_date('c', $post) }}">
        {{ get_the_date('', $post) }}
      </time>

      @php
        $categories = get_the_category($post->ID);
      @endphp

      @if ($categories)
        <span class="text-charcoal-300">|</span>
        <span>
          @foreach ($categories as $index => $category)
            {{ $category->name }}@if ($index < count($categories) - 1), @endif
          @endforeach
        </span>
      @endif
    </div>
  </header>

  <div class="font-inter text-base text-charcoal-600 leading-relaxed mb-(--spacing-md)">
    {!! get_the_excerpt($post) !!}
  </div>

  <a href="{{ get_permalink($post) }}" class="btn btn-sm btn-primary">
    {{ __('Pročitaj više', 'sage') }}
  </a>
</article>
