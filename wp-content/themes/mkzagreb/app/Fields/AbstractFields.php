<?php

namespace App\Fields;

use App\Fields\Contracts\FieldsContract;
use Carbon_Fields\Field;

abstract class AbstractFields implements FieldsContract
{
    protected static function text(string $name, string $label): Field\Text_Field
    {
        return Field::make('text', $name, $label);
    }

    protected static function textarea(string $name, string $label): Field\Textarea_Field
    {
        return Field::make('textarea', $name, $label);
    }

    protected static function richText(string $name, string $label): Field\Rich_Text_Field
    {
        return Field::make('rich_text', $name, $label);
    }

    protected static function image(string $name, string $label): Field\Image_Field
    {
        return Field::make('image', $name, $label);
    }

    protected static function getImageUrl(int $attachmentId): ?string
    {
        if (! $attachmentId) {
            return null;
        }

        return wp_get_attachment_url($attachmentId) ?: null;
    }

    protected static function select(string $name, string $label, array $options): Field\Select_Field
    {
        return Field::make('select', $name, $label)
            ->set_options($options);
    }

    protected static function checkbox(string $name, string $label): Field\Checkbox_Field
    {
        return Field::make('checkbox', $name, $label);
    }

    protected static function separator(string $name, string $label): Field\Separator_Field
    {
        return Field::make('separator', $name, $label);
    }
}
