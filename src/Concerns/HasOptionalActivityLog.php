<?php

namespace DgFuadmhnr\BilingualCore\Concerns;

use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

trait HasOptionalActivityLog
{
    public static function bootHasOptionalActivityLog(): void
    {
        if (! config('bilingual-core.enable_activity_log', false)) {
            return;
        }

        if (! trait_exists(LogsActivity::class)) {
            return;
        }

        static::registerActivitylogObservers();
    }

    protected static function registerActivitylogObservers(): void
    {
        if (method_exists(static::class, 'bootLogsActivity')) {
            static::bootLogsActivity();
        }
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
