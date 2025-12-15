<footer class="bg-charcoal-900 text-white py-8">
  <div class="container mx-auto px-6">
    <div class="flex flex-col md:flex-row items-center justify-between gap-4">
      <p class="text-sm text-charcoal-400 m-0">
        &copy; {{ date('Y') }} Mačevalački Klub Zagreb
      </p>

      @if (has_nav_menu('secondary_navigation'))
        <nav class="md:ml-auto aria-label="{{ __('Sekundarna navigacija', 'sage') }}">
          {!! wp_nav_menu([
            'theme_location' => 'secondary_navigation',
            'container' => false,
            'menu_class' => 'flex flex-wrap justify-center gap-x-6 gap-y-2 list-none m-0 p-0',
            'echo' => false,
            'depth' => 1,
            'link_before' => '<span class="text-sm text-charcoal-400 hover:text-white transition-colors">',
            'link_after' => '</span>',
          ]) !!}
        </nav>
      @endif

      <a
        href="https://www.facebook.com/mkzagreb"
        target="_blank"
        rel="noopener noreferrer"
        class="text-charcoal-400 hover:text-white transition-colors"
        aria-label="Facebook"
      >
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
        </svg>
      </a>
    </div>
  </div>
</footer>
