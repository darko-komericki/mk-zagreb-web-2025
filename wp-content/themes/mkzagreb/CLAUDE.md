# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

WordPress theme for MK Zagreb based on Sage 11 (Roots). Uses Laravel Blade templating, Tailwind CSS 4, Vite, and Carbon Fields for custom meta boxes. Acorn provides Laravel functionality within WordPress.

## Commands

```bash
npm run dev              # Vite dev server with HMR
npm run build            # Production build
composer install         # PHP dependencies
./vendor/bin/pint        # PHP code formatting (Laravel Pint)
npm run translate        # Generate POT and update PO files
npm run translate:compile # Compile MO and JSON files
```

## Architecture

### Carbon Fields System (app/Fields/)

Custom meta fields use Carbon Fields with an abstract base pattern:

- `AbstractFields` - Base class with helper methods (`text()`, `image()`, `richText()`, etc.)
- Field classes extend `AbstractFields` and implement `register()` for field containers and `get()` for data retrieval
- Register new field classes in `ThemeServiceProvider::$fields` array

**Creating a new Fields class:**
```php
class ExampleFields extends AbstractFields
{
    public static function register(): void
    {
        Container::make('post_meta', __('Label', THEME_TEXT_DOMAIN))
            ->where('post_type', '=', 'page')
            ->add_fields([...]);
    }

    public static function get(?int $postId = null): array
    {
        // Parse and return field data
    }
}
```

### Module System (Home Page)

The home page uses a modular content system:
- `ModulesFields` defines available modules as complex field types
- Modules are stored in `page_modules` meta field
- View Composer (`Home.php`) calls `ModulesFields::get()` to retrieve parsed module data
- Template iterates modules and includes corresponding view from `resources/views/modules/`
- Module type names use underscores in PHP, hyphens in view filenames (e.g., `intro_animated` → `modules/intro-animated.blade.php`)

### View Composers (app/View/Composers/)

- Extend `Roots\Acorn\View\Composer`
- Set `$views` array to target specific templates
- `with()` method returns data array for the view
- Public methods can also be called directly from templates

### Frontend

- CSS imports component files in `resources/css/components/`
- Uses CSS custom properties defined in `theme.css`
- Alpine.js for interactivity, Lenis for smooth scrolling
- Button styles use clip-path for cut-corner aesthetic

### Constants (app/constants.php)

- `THEME_TEXT_DOMAIN` - Use for all translatable strings
- `THEME_VERSION` - Theme version number

## File Locations

- Page templates: `resources/views/template-*.blade.php`
- Modules: `resources/views/modules/`
- Blade components: `resources/views/components/`
- CSS components: `resources/css/components/`
