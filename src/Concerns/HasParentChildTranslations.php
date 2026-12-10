<?php

namespace DgFuadmhnr\BilingualCore\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasParentChildTranslations
{
    public const LANGUAGE_ID = 'id';

    public const LANGUAGE_EN = 'en';

    public static function bootHasParentChildTranslations(): void
    {
        static::deleting(function (Model $model): void {
            if (method_exists($model, 'isParentRecord') && $model->isParentRecord()) {
                $model->children()->get()->each->delete();
            }
        });
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(static::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(static::class, 'parent_id');
    }

    public function scopeForLocale(Builder $query, ?string $locale = null): Builder
    {
        $locale ??= app()->getLocale();
        $defaultLocale = static::defaultLocale();

        $query->where('language', $locale);

        if ($locale === $defaultLocale) {
            return $query->whereNull('parent_id');
        }

        return $query->whereNotNull('parent_id');
    }

    public function scopePrimaryOnly(Builder $query): Builder
    {
        return $query
            ->where('language', static::defaultLocale())
            ->whereNull('parent_id');
    }

    public function scopeTranslationsOnly(Builder $query): Builder
    {
        return $query
            ->where('language', static::secondaryLocale())
            ->whereNotNull('parent_id');
    }

    public function scopeWithTranslation(Builder $query): Builder
    {
        return $query->with(['children', 'parent']);
    }

    public function translation(?string $locale = null): ?static
    {
        $locale ??= static::secondaryLocale();

        if ($this->language === $locale) {
            return $this;
        }

        if ($this->isParentRecord()) {
            if ($this->relationLoaded('children')) {
                return $this->children->firstWhere('language', $locale);
            }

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

            if ($parent->relationLoaded('children')) {
                return $parent->children->firstWhere('language', $locale);
            }

            return $parent->children()->where('language', $locale)->first();
        }

        return null;
    }

    public function hasTranslation(?string $locale = null): bool
    {
        return $this->translation($locale) !== null;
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

    protected function generateUniqueTranslationSlug(string $locale): string
    {
        $baseSlug = $this->slug.'-'.$locale;
        $slug = $baseSlug;
        $counter = 1;

        while (static::where('slug', $slug)->where('language', $locale)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
