<?php

namespace DgFuadmhnr\BilingualCore\Concerns;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasParentChildTranslations
{
    public const LANGUAGE_ID = 'id';

    public const LANGUAGE_EN = 'en';

    public function parent(): BelongsTo
    {
        return $this->belongsTo(static::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(static::class, 'parent_id');
    }

    public function translation(?string $locale = null): ?static
    {
        $locale ??= static::secondaryLocale();

        if ($this->language === $locale) {
            return $this;
        }

        if ($this->isParentRecord()) {
            return $this->children()->where('language', $locale)->first();
        }

        if ($this->isChildRecord()) {
            $parent = $this->parent;

            if (! $parent) {
                return null;
            }

            if ($locale === static::defaultLocale()) {
                return $parent;
            }

            return $parent->children()->where('language', $locale)->first();
        }

        return null;
    }

    public function isParentRecord(): bool
    {
        return $this->language === static::defaultLocale() && $this->parent_id === null;
    }

    public function isChildRecord(): bool
    {
        return $this->parent_id !== null;
    }

    public static function defaultLocale(): string
    {
        return (string) config('bilingual-core.default_locale', self::LANGUAGE_ID);
    }

    public static function secondaryLocale(): string
    {
        return (string) config('bilingual-core.secondary_locale', self::LANGUAGE_EN);
    }

    /**
     * @return array<string, string>
     */
    public static function supportedLocales(): array
    {
        return config('bilingual-core.locales', [
            self::LANGUAGE_ID => 'Indonesia (ID)',
            self::LANGUAGE_EN => 'English (EN)',
        ]);
    }
}
