<!doctype html>
<html @php(language_attributes())>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Favicons --}}
    <link rel="icon" type="image/png" href="{{ get_theme_file_uri('public/build/favicon/favicon-96x96.png') }}" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="{{ get_theme_file_uri('public/build/favicon/favicon.svg') }}">
    <link rel="shortcut icon" href="{{ get_theme_file_uri('public/build/favicon/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ get_theme_file_uri('public/build/favicon/apple-touch-icon.png') }}">
    <meta name="apple-mobile-web-app-title" content="MK Zagreb">
    <link rel="manifest" href="{{ get_theme_file_uri('public/build/favicon/site.webmanifest') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Tektur:wght@400..900&display=swap" rel="stylesheet">
    @stack('preload')
    @php(do_action('get_header'))
    @php(wp_head())

    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>

  <body @php(body_class())>
    @php(wp_body_open())

    <div id="app">
      <a class="sr-only focus:not-sr-only" href="#main">
        {{ __('Preskoči na sadržaj', 'sage') }}
      </a>

      @include('sections.header')

      <main id="main" class="main @yield('main-class', 'pt-[var(--nav-wrapper-height)]')">
        @yield('content')
      </main>

      @hasSection('sidebar')
        <aside class="sidebar">
          @yield('sidebar')
        </aside>
      @endif

      @include('sections.footer')
    </div>

    @stack('scripts')
    @php(do_action('get_footer'))
    @php(wp_footer())
  </body>
</html>
