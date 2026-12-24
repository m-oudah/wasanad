<?php

namespace App\Models\Concerns;

trait HasBilingualAttributes
{
    public function localized(string $field, ?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        $primary = "{$field}_{$locale}";
        $fallback = $locale === 'ar' ? "{$field}_en" : "{$field}_ar";

        return $this->{$primary} ?: $this->{$fallback};
    }
}
