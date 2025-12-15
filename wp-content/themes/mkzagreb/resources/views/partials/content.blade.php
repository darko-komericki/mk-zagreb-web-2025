<article @php(post_class('pb-(--spacing-xl) mb-(--spacing-xl) border-b border-charcoal-200 last:border-0'))>
  <header class="mb-(--spacing-md)">
    <h2 class="font-tektur text-xl md:text-2xl font-semibold leading-tight mb-(--spacing-sm)">
      <a href="{{ get_permalink() }}" class="text-charcoal-900 hover:text-primary-600 transition-colors">
        {!! $title !!}
      </a>
    </h2>

    @include('partials.entry-meta')
  </header>

  <div class="font-inter text-base text-charcoal-600 leading-relaxed mb-(--spacing-md)">
    @php(the_excerpt())
  </div>

  <a href="{{ get_permalink() }}" class="btn btn-sm btn-primary">
    {{ __('Pročitaj više', 'sage') }}
  </a>
</article>
