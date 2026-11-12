<?php

namespace App\Cms;

/**
 * Tiny field-definition builders used by the page registries.
 * Every field carries its own default so the registry is the single source of truth:
 * the same array drives the admin form, the seeder and the front-end fallback.
 */
class F
{
    public static function text(string $name, string $label, string $default = '', array $o = []): array
    {
        return ['type' => 'text', 'name' => $name, 'label' => $label, 'default' => $default] + $o;
    }

    public static function textarea(string $name, string $label, string $default = '', array $o = []): array
    {
        return ['type' => 'textarea', 'name' => $name, 'label' => $label, 'default' => $default] + $o;
    }

    public static function url(string $name, string $label, string $default = '#', array $o = []): array
    {
        return ['type' => 'url', 'name' => $name, 'label' => $label, 'default' => $default] + $o;
    }

    public static function image(string $name, string $label, string $default = '', array $o = []): array
    {
        return ['type' => 'image', 'name' => $name, 'label' => $label, 'default' => $default] + $o;
    }

    public static function toggle(string $name, string $label, bool $default = false, array $o = []): array
    {
        return ['type' => 'toggle', 'name' => $name, 'label' => $label, 'default' => $default] + $o;
    }

    public static function select(string $name, string $label, array $options, string $default = '', array $o = []): array
    {
        return ['type' => 'select', 'name' => $name, 'label' => $label, 'options' => $options, 'default' => $default] + $o;
    }

    public static function repeater(string $name, string $label, array $fields, array $default = [], array $o = []): array
    {
        return ['type' => 'repeater', 'name' => $name, 'label' => $label, 'fields' => $fields, 'default' => $default] + $o;
    }

    public static function section(string $label, array $fields, string $description = ''): array
    {
        return ['label' => $label, 'description' => $description, 'fields' => $fields];
    }
}
