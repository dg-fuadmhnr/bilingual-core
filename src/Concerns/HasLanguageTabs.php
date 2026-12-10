<?php

namespace DgFuadmhnr\BilingualCore\Concerns;

use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

trait HasLanguageTabs
{
    public function getDefaultActiveTab(): string|int|null
    {
        return (string) config('bilingual-core.default_locale', HasParentChildTranslations::LANGUAGE_ID);
    }

    /**
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        $modelClass = static::getResource()::getModel();
        $defaultLocale = $modelClass::defaultLocale();
        $secondaryLocale = $modelClass::secondaryLocale();
        $locales = $modelClass::supportedLocales();

        return [
            $defaultLocale => Tab::make($locales[$defaultLocale] ?? strtoupper($defaultLocale))
                ->modifyQueryUsing(fn (Builder $query): Builder => $query
                    ->where('language', $defaultLocale)
                    ->whereNull('parent_id'))
                ->badge(fn (): int => $modelClass::query()
                    ->where('language', $defaultLocale)
                    ->whereNull('parent_id')
                    ->count())
                ->badgeColor('success'),

            $secondaryLocale => Tab::make($locales[$secondaryLocale] ?? strtoupper($secondaryLocale))
                ->modifyQueryUsing(fn (Builder $query): Builder => $query
                    ->where('language', $secondaryLocale)
                    ->whereNotNull('parent_id'))
                ->badge(fn (): int => $modelClass::query()
                    ->where('language', $secondaryLocale)
                    ->whereNotNull('parent_id')
                    ->count())
                ->badgeColor('info'),

            'all' => Tab::make(__('bilingual-core::core.filters.all'))
                ->badge(fn (): int => $modelClass::query()->count()),
        ];
    }
}
