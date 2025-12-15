@extends('layouts.app')

@section('content')
  <div class="bg-light">
    <div class="max-w-(--measure-wide) mx-auto px-(--spacing-lg) py-(--spacing-4xl)">
      @while(have_posts()) @php(the_post())
        @include('partials.page-header')
        @includeFirst(['partials.content-page', 'partials.content'])
      @endwhile
    </div>
  </div>
@endsection
