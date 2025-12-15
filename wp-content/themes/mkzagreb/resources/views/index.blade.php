@extends('layouts.app')

@section('content')
  <div class="bg-light">
    <div class="max-w-(--measure-wide) mx-auto px-(--spacing-lg) py-(--spacing-4xl)">
      @include('partials.page-header')

      @if (! have_posts())
        <x-alert type="warning">
          {!! __('Nažalost, nema rezultata.', 'sage') !!}
        </x-alert>

        {!! get_search_form(false) !!}
      @endif

      <div class="space-y-(--spacing-xl)">
        @while(have_posts()) @php(the_post())
          @includeFirst(['partials.content-' . get_post_type(), 'partials.content'])
        @endwhile
      </div>

      <div class="mt-(--spacing-2xl) pt-(--spacing-xl) border-t border-charcoal-200">
        @include('partials.pagination')
      </div>
    </div>
  </div>
@endsection
