<form role="search" method="get" class="search-form" action="{{ home_url('/') }}">
  <label>
    <span class="sr-only">
      {{ _x('Pretraži:', 'label', THEME_TEXT_DOMAIN) }}
    </span>

    <input
      type="search"
      placeholder="{!! esc_attr_x('Pretraži&hellip;', 'placeholder', THEME_TEXT_DOMAIN) !!}"
      value="{{ get_search_query() }}"
      name="s"
    >
  </label>

  <button>{{ _x('Pretraži', 'submit button', THEME_TEXT_DOMAIN) }}</button>
</form>
