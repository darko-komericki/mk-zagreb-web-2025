<?php

namespace App\Fields;

use Carbon_Fields\Container;

class AnnouncementFields extends AbstractFields
{
    public static function register(): void
    {
        Container::make('theme_options', __('Announcement Options', THEME_TEXT_DOMAIN))
            ->set_page_parent('options-general.php')
            ->add_fields([
                self::checkbox('announcement_enabled', __('Omogući announcement bar', THEME_TEXT_DOMAIN))
                    ->set_default_value(false),

                self::text('announcement_text', __('Tekst', THEME_TEXT_DOMAIN))
                    ->set_width(100),

                self::text('announcement_cta_text', __('CTA tekst', THEME_TEXT_DOMAIN))
                    ->set_width(50),

                self::text('announcement_cta_url', __('CTA link', THEME_TEXT_DOMAIN))
                    ->set_width(50),

                self::checkbox('announcement_dismissible', __('Korisnik može zatvoriti', THEME_TEXT_DOMAIN))
                    ->set_default_value(true),
            ]);
    }

    public static function get(): array
    {
        return [
            'enabled' => (bool) carbon_get_theme_option('announcement_enabled'),
            'text' => carbon_get_theme_option('announcement_text') ?: '',
            'ctaText' => carbon_get_theme_option('announcement_cta_text') ?: '',
            'ctaUrl' => carbon_get_theme_option('announcement_cta_url') ?: '#',
            'dismissible' => (bool) carbon_get_theme_option('announcement_dismissible'),
        ];
    }
}
