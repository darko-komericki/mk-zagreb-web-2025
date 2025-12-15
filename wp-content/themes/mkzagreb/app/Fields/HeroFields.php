<?php

namespace App\Fields;

use Carbon_Fields\Container;

class HeroFields extends AbstractFields
{
    public static function register(): void
    {
        Container::make('post_meta', __('Hero sekcija', THEME_TEXT_DOMAIN))
            ->where('post_template', '=', 'template-home.blade.php')
            ->add_fields([
                self::text('hero_title', __('Naslov', THEME_TEXT_DOMAIN))
                    ->set_default_value('Dobrodošli'),

                self::textarea('hero_subtitle', __('Podnaslov', THEME_TEXT_DOMAIN))
                    ->set_rows(2),

                self::image('hero_image', __('Pozadinska slika', THEME_TEXT_DOMAIN)),

                self::text('hero_image_caption', __('Potpis slike', THEME_TEXT_DOMAIN))
                    ->set_help_text(__('npr. Foto: Ivan Horvat', THEME_TEXT_DOMAIN)),

                self::select('hero_overlay', __('Prekrivač', THEME_TEXT_DOMAIN), [
                    'dark' => __('Tamno', THEME_TEXT_DOMAIN),
                    'darker' => __('Tamnije', THEME_TEXT_DOMAIN),
                    'light' => __('Svijetlo', THEME_TEXT_DOMAIN),
                    'gradient' => __('Gradijent', THEME_TEXT_DOMAIN),
                    'none' => __('Ništa', THEME_TEXT_DOMAIN),
                ])->set_default_value('gradient'),

                self::select('hero_align', __('Poravnanje sadržaja', THEME_TEXT_DOMAIN), [
                    'left' => __('Lijevo', THEME_TEXT_DOMAIN),
                    'center' => __('Centar', THEME_TEXT_DOMAIN),
                    'right' => __('Desno', THEME_TEXT_DOMAIN),
                ])->set_default_value('left'),

                self::select('hero_height', __('Visina', THEME_TEXT_DOMAIN), [
                    'screen' => __('Cijeli ekran', THEME_TEXT_DOMAIN),
                    'large' => __('Veliko (80vh)', THEME_TEXT_DOMAIN),
                    'medium' => __('Srednje (60vh)', THEME_TEXT_DOMAIN),
                    'small' => __('Malo (40vh)', THEME_TEXT_DOMAIN),
                ])->set_default_value('screen'),

                self::checkbox('hero_show_scroll', __('Prikaži indikator skrolanja', THEME_TEXT_DOMAIN))
                    ->set_default_value(true),
            ]);
    }

    public static function get(int $postId = null): array
    {
        $postId = $postId ?: get_the_ID();
        $imageId = (int) carbon_get_post_meta($postId, 'hero_image');

        return [
            'title' => carbon_get_post_meta($postId, 'hero_title') ?: __('Dobrodošli', THEME_TEXT_DOMAIN),
            'subtitle' => carbon_get_post_meta($postId, 'hero_subtitle') ?: null,
            'image' => self::getImageUrl($imageId),
            'imageId' => $imageId ?: null,
            'imageCaption' => carbon_get_post_meta($postId, 'hero_image_caption') ?: '',
            'overlay' => carbon_get_post_meta($postId, 'hero_overlay') ?: 'gradient',
            'align' => carbon_get_post_meta($postId, 'hero_align') ?: 'left',
            'height' => carbon_get_post_meta($postId, 'hero_height') ?: 'screen',
            'showScroll' => (bool) carbon_get_post_meta($postId, 'hero_show_scroll'),
        ];
    }
}
