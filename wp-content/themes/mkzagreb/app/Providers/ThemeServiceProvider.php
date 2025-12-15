<?php

namespace App\Providers;

use App\Fields\AnnouncementFields;
use App\Fields\HeroFields;
use App\Fields\ModulesFields;
use Carbon_Fields\Carbon_Fields;
use Roots\Acorn\Sage\SageServiceProvider;

class ThemeServiceProvider extends SageServiceProvider
{
    /**
     * Field classes to register.
     */
    protected array $fields = [
        AnnouncementFields::class,
        HeroFields::class,
        ModulesFields::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        parent::register();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        parent::boot();

        $this->bootCarbonFields();
    }

    /**
     * Boot Carbon Fields and register field containers.
     */
    protected function bootCarbonFields(): void
    {
        add_action('after_setup_theme', fn () => Carbon_Fields::boot());

        add_action('carbon_fields_register_fields', function () {
            foreach ($this->fields as $fieldClass) {
                $fieldClass::register();
            }
        });
    }
}
