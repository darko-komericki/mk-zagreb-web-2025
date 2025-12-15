@php
  $pagination = paginate_links([
    'type' => 'array',
    'prev_text' => '&larr;',
    'next_text' => '&rarr;',
    'mid_size' => 2,
  ]);
@endphp

@if ($pagination)
  <nav class="pagination" aria-label="{{ __('Stranice', 'sage') }}">
    <ul class="pagination__list">
      @foreach ($pagination as $link)
        <li class="pagination__item">
          {!! $link !!}
        </li>
      @endforeach
    </ul>
  </nav>
@endif
