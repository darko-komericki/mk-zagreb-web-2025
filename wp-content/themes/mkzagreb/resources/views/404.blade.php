@extends('layouts.app')

@section('content')
  <div class="flex flex-col items-center justify-center text-center py-20 gap-6">
    <h1 class="mb-4 text-4xl font-bold">404</h1>
    <p class="mb-8 text-lg">{{ __('Stranica koju tražite ne postoji.', THEME_TEXT_DOMAIN) }}</p>
    <a href="{{ home_url('/') }}" class="btn btn-base btn-primary">
      {{ __('Povratak na naslovnicu', THEME_TEXT_DOMAIN) }}
    </a>
  </div>
@endsection
