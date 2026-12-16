<?php

namespace App\Models\Concerns;

trait HasLocalizedAttributes
{
    public function localized(string $attribute): ?string
    {
        $locale = app()->getLocale() === 'id' ? 'id' : 'en';
        $localizedKey = "{$attribute}_{$locale}";
        $fallbackKey = "{$attribute}_en";

        $value = $this->{$localizedKey} ?? null;

        if ($value !== null && $value !== '') {
            return $value;
        }

        return $this->{$fallbackKey} ?? null;
    }
}
