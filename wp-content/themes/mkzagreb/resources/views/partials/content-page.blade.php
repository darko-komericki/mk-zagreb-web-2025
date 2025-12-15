@if (has_post_thumbnail())
  <figure class="mb-(--spacing-2xl) -mx-(--spacing-lg) md:mx-0">
    {!! get_the_post_thumbnail(null, 'large', [
      'class' => 'w-full h-auto rounded-none md:rounded-lg object-cover',
      'loading' => 'eager',
    ]) !!}
    @if ($caption = get_the_post_thumbnail_caption())
      <figcaption class="font-inter text-sm text-charcoal-500 mt-(--spacing-sm) px-(--spacing-lg) md:px-0">
        {{ $caption }}
      </figcaption>
    @endif
  </figure>
@endif

<div class="prose prose-charcoal max-w-(--measure-base)">
  @php(the_content())
</div>

@if ($pagination())
  <footer class="mt-(--spacing-2xl) pt-(--spacing-xl) border-t border-charcoal-200">
    <nav class="page-nav flex gap-(--spacing-md)" aria-label="Stranica">
      {!! $pagination !!}
    </nav>
  </footer>
@endif
