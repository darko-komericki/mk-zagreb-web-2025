{{--
  Template Name: Novosti
--}}

@extends('layouts.app')

@section('content')
  <div class="bg-light">
    <div class="max-w-(--measure-wide) mx-auto px-(--spacing-lg) py-(--spacing-4xl)">
      <header class="mb-(--spacing-2xl)">
        <h1 class="font-tektur text-3xl md:text-4xl font-bold text-charcoal-900">
          {!! $title !!}
        </h1>
      </header>

      @if ($posts->isEmpty())
        <x-alert type="warning">
          {!! __('Nema novosti.', 'sage') !!}
        </x-alert>
      @else
        <div class="space-y-(--spacing-xl)">
          @foreach ($posts as $post)
            @include('partials.content-news', ['post' => $post])
          @endforeach
        </div>

        @if ($pagination['hasPages'])
          <div class="mt-(--spacing-2xl) pt-(--spacing-xl) border-t border-charcoal-200">
            <nav class="pagination" aria-label="{{ __('Stranice', 'sage') }}">
              <ul class="pagination__list">
                {{-- Previous --}}
                @if ($pagination['currentPage'] <= 1)
                  <li class="pagination__item">
                    <span class="dots">&larr;</span>
                  </li>
                @else
                  <li class="pagination__item">
                    <a href="{{ get_pagenum_link($pagination['currentPage'] - 1) }}">&larr;</a>
                  </li>
                @endif

                {{-- Page numbers --}}
                @for ($i = 1; $i <= $pagination['lastPage']; $i++)
                  <li class="pagination__item">
                    @if ($i === $pagination['currentPage'])
                      <span class="current">{{ $i }}</span>
                    @else
                      <a href="{{ get_pagenum_link($i) }}">{{ $i }}</a>
                    @endif
                  </li>
                @endfor

                {{-- Next --}}
                @if ($pagination['currentPage'] >= $pagination['lastPage'])
                  <li class="pagination__item">
                    <span class="dots">&rarr;</span>
                  </li>
                @else
                  <li class="pagination__item">
                    <a href="{{ get_pagenum_link($pagination['currentPage'] + 1) }}">&rarr;</a>
                  </li>
                @endif
              </ul>
            </nav>
          </div>
        @endif
      @endif
    </div>
  </div>
@endsection
