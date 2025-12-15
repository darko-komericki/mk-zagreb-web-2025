@extends('layouts.app')

@section('content')
  @include('partials.page-header')

  @if (! have_posts())
    <x-alert type="warning">
      {!! __('Stranica koju tražite ne postoji.', THEME_TEXT_DOMAIN) !!}
    </x-alert>

    {!! get_search_form(false) !!}
  @endif
@endsection
