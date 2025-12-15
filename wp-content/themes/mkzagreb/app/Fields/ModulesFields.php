<?php

namespace App\Fields;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class ModulesFields extends AbstractFields
{
    public const MODULE_INTRO = 'intro';

    public const MODULE_INTRO_ANIMATED = 'intro_animated';

    public const MODULE_POSTS = 'posts';

    public const MODULE_IMAGE_BREAK = 'image_break';

    public const MODULE_SCHEDULE = 'schedule';

    public const MODULE_CONTACT = 'kontakt';

    public static function register(): void
    {
        Container::make('post_meta', __('Moduli stranice', THEME_TEXT_DOMAIN))
            ->where('post_template', '=', 'template-home.blade.php')
            ->set_priority('high')
            ->add_fields([
                Field::make('complex', 'page_modules', __('Sadržaj stranice', THEME_TEXT_DOMAIN))
                    ->set_layout('tabbed-vertical')
                    ->set_header_template('<%- { intro: "Intro", intro_animated: "Animirani intro", posts: "Vijesti", image_break: "Galerija slika", schedule: "Termini", kontakt: "Kontakt" }[_type] || _type %>')
                    ->add_fields(self::MODULE_INTRO, __('Intro', THEME_TEXT_DOMAIN), self::introFields())
                    ->add_fields(self::MODULE_INTRO_ANIMATED, __('Animirani intro', THEME_TEXT_DOMAIN), self::introAnimatedFields())
                    ->add_fields(self::MODULE_POSTS, __('Vijesti', THEME_TEXT_DOMAIN), self::postsFields())
                    ->add_fields(self::MODULE_IMAGE_BREAK, __('Galerija slika', THEME_TEXT_DOMAIN), self::imageBreakFields())
                    ->add_fields('kontakt', __('Kontakt', THEME_TEXT_DOMAIN), self::contactFields())
                    ->add_fields(self::MODULE_SCHEDULE, __('Termini', THEME_TEXT_DOMAIN), self::scheduleFields()),
            ]);
    }

    protected static function introFields(): array
    {
        return [
            self::richText('content', __('Sadržaj', THEME_TEXT_DOMAIN))
                ->set_help_text(__('Koristi [image1], [image2], [image3] za umetanje slika u tekst', THEME_TEXT_DOMAIN)),
            self::image('image_1', __('Slika 1', THEME_TEXT_DOMAIN))
                ->set_help_text('[image1]'),
            self::image('image_2', __('Slika 2', THEME_TEXT_DOMAIN))
                ->set_help_text('[image2]'),
            self::image('image_3', __('Slika 3', THEME_TEXT_DOMAIN))
                ->set_help_text('[image3]'),
        ];
    }

    protected static function introAnimatedFields(): array
    {
        return [
            self::textarea('animated_text', __('Tekst', THEME_TEXT_DOMAIN))
                ->set_help_text(__('Tekst koji se otkriva prilikom skrolanja', THEME_TEXT_DOMAIN))
                ->set_rows(4),
        ];
    }

    protected static function postsFields(): array
    {
        return [
            self::text('posts_title', __('Naslov sekcije', THEME_TEXT_DOMAIN))
                ->set_default_value('Vijesti'),
            self::select('posts_count', __('Broj članaka', THEME_TEXT_DOMAIN), [
                '3' => '3',
                '6' => '6',
                '9' => '9',
                '12' => '12',
            ])->set_default_value('6'),
            self::select('posts_columns', __('Broj stupaca', THEME_TEXT_DOMAIN), [
                '2' => '2',
                '3' => '3',
                '4' => '4',
            ])->set_default_value('3'),
            self::checkbox('posts_show_images', __('Prikaži slike', THEME_TEXT_DOMAIN))
                ->set_default_value(true),
        ];
    }

    protected static function imageBreakFields(): array
    {
        return [
            self::image('image_left', __('Lijeva slika', THEME_TEXT_DOMAIN)),
            self::text('caption_left', __('Potpis lijeve slike', THEME_TEXT_DOMAIN)),
            self::image('image_right', __('Desna slika', THEME_TEXT_DOMAIN)),
            self::text('caption_right', __('Potpis desne slike', THEME_TEXT_DOMAIN)),
        ];
    }

    protected static function scheduleFields(): array
    {
        return [
            self::text('schedule_title', __('Naslov sekcije', THEME_TEXT_DOMAIN))
                ->set_default_value('Termini grupa'),
            Field::make('complex', 'schedule_groups', __('Grupe', THEME_TEXT_DOMAIN))
                ->set_layout('tabbed-vertical')
                ->add_fields([
                    self::text('group_name', __('Naziv grupe', THEME_TEXT_DOMAIN))
                        ->set_required(true),
                    Field::make('complex', 'group_times', __('Termini', THEME_TEXT_DOMAIN))
                        ->set_layout('tabbed-horizontal')
                        ->add_fields([
                            self::text('time_slot', __('Termin', THEME_TEXT_DOMAIN))
                                ->set_required(true)
                                ->set_help_text('npr. pon – sri – pet: 19:15 – 20:45'),
                        ]),
                ]),
        ];
    }

    protected static function contactFields(): array
    {
        return [
            self::text('contact_title', __('Naslov sekcije', THEME_TEXT_DOMAIN))
                ->set_default_value('Gdje smo?'),
            self::text('address_card_title', __('Naslov kartice adrese', THEME_TEXT_DOMAIN))
                ->set_default_value('Adresa'),
            self::textarea('address_temporary', __('Privremena adresa', THEME_TEXT_DOMAIN))
                ->set_rows(3),
            self::textarea('address_permanent', __('Stalna adresa', THEME_TEXT_DOMAIN))
                ->set_rows(3),
            self::textarea('address_note', __('Napomena', THEME_TEXT_DOMAIN))
                ->set_rows(2),
            self::text('contacts_card_title', __('Naslov kartice kontakata', THEME_TEXT_DOMAIN))
                ->set_default_value('Kontakti'),
            Field::make('complex', 'contact_persons', __('Kontakt osobe', THEME_TEXT_DOMAIN))
                ->set_layout('tabbed-horizontal')
                ->add_fields([
                    self::text('person_name', __('Ime', THEME_TEXT_DOMAIN)),
                    self::text('person_phone', __('Telefon', THEME_TEXT_DOMAIN)),
                ]),
            self::text('contact_email', __('Email', THEME_TEXT_DOMAIN)),
        ];
    }

    public static function get(?int $postId = null): array
    {
        $postId = $postId ?: get_the_ID();
        $modules = carbon_get_post_meta($postId, 'page_modules') ?: [];

        return array_map(fn ($module) => self::parseModule($module), $modules);
    }

    protected static function parseModule(array $module): array
    {
        $type = $module['_type'] ?? '';

        return match ($type) {
            self::MODULE_INTRO => self::parseIntroModule($module),
            self::MODULE_INTRO_ANIMATED => self::parseIntroAnimatedModule($module),
            self::MODULE_POSTS => self::parsePostsModule($module),
            self::MODULE_IMAGE_BREAK => self::parseImageBreakModule($module),
            self::MODULE_SCHEDULE => self::parseScheduleModule($module),
            self::MODULE_CONTACT => self::parseContactModule($module),
            default => ['type' => $type, 'data' => $module],
        };
    }

    protected static function parseIntroModule(array $module): array
    {
        return [
            'type' => self::MODULE_INTRO,
            'data' => [
                'content' => $module['content'] ?? '',
                'images' => array_filter([
                    self::getImageUrl((int) ($module['image_1'] ?? 0)),
                    self::getImageUrl((int) ($module['image_2'] ?? 0)),
                    self::getImageUrl((int) ($module['image_3'] ?? 0)),
                ]),
            ],
        ];
    }

    protected static function parseIntroAnimatedModule(array $module): array
    {
        return [
            'type' => self::MODULE_INTRO_ANIMATED,
            'data' => [
                'text' => $module['animated_text'] ?? '',
            ],
        ];
    }

    protected static function parsePostsModule(array $module): array
    {
        return [
            'type' => self::MODULE_POSTS,
            'data' => [
                'title' => $module['posts_title'] ?? 'Vijesti',
                'count' => (int) ($module['posts_count'] ?? 6),
                'columns' => (int) ($module['posts_columns'] ?? 3),
                'showImages' => (bool) ($module['posts_show_images'] ?? true),
            ],
        ];
    }

    protected static function parseImageBreakModule(array $module): array
    {
        return [
            'type' => self::MODULE_IMAGE_BREAK,
            'data' => [
                'imageLeft' => self::getImageUrl((int) ($module['image_left'] ?? 0)),
                'captionLeft' => $module['caption_left'] ?? '',
                'imageRight' => self::getImageUrl((int) ($module['image_right'] ?? 0)),
                'captionRight' => $module['caption_right'] ?? '',
            ],
        ];
    }

    protected static function parseScheduleModule(array $module): array
    {
        $groups = $module['schedule_groups'] ?? [];

        return [
            'type' => self::MODULE_SCHEDULE,
            'data' => [
                'title' => $module['schedule_title'] ?? 'Termini grupa',
                'groups' => array_map(fn ($group) => [
                    'name' => $group['group_name'] ?? '',
                    'times' => array_map(
                        fn ($time) => $time['time_slot'] ?? '',
                        $group['group_times'] ?? []
                    ),
                ], $groups),
            ],
        ];
    }

    protected static function parseContactModule(array $module): array
    {
        $persons = $module['contact_persons'] ?? [];

        return [
            'type' => self::MODULE_CONTACT,
            'data' => [
                'title' => $module['contact_title'] ?? 'Gdje smo?',
                'address' => [
                    'cardTitle' => $module['address_card_title'] ?? 'Adresa',
                    'temporary' => $module['address_temporary'] ?? '',
                    'permanent' => $module['address_permanent'] ?? '',
                    'note' => $module['address_note'] ?? '',
                ],
                'contacts' => [
                    'cardTitle' => $module['contacts_card_title'] ?? 'Kontakti',
                    'persons' => array_map(fn ($person) => [
                        'name' => $person['person_name'] ?? '',
                        'phone' => $person['person_phone'] ?? '',
                    ], $persons),
                    'email' => $module['contact_email'] ?? '',
                ],
            ],
        ];
    }
}
