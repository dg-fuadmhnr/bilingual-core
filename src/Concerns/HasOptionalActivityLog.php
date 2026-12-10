<?php

namespace DgFuadmhnr\BilingualCore\Concerns;

use Illuminate\Database\Eloquent\Model;

trait HasOptionalActivityLog
{
    public static function bootHasOptionalActivityLog(): void
    {
        if (! static::shouldLogOptionalActivity()) {
            return;
        }

        static::created(function (Model $model): void {
            static::recordOptionalActivity($model, 'created', [
                'attributes' => $model->getAttributes(),
            ]);
        });

        static::updated(function (Model $model): void {
            $changes = $model->getChanges();
            unset($changes['updated_at']);

            if ($changes === []) {
                return;
            }

            $old = array_intersect_key($model->getOriginal(), $changes);

            static::recordOptionalActivity($model, 'updated', [
                'attributes' => $changes,
                'old' => $old,
            ]);
        });

        static::deleted(function (Model $model): void {
            static::recordOptionalActivity($model, 'deleted', [
                'old' => $model->getOriginal(),
            ]);
        });
    }

    protected static function shouldLogOptionalActivity(): bool
    {
        if (! function_exists('activity')) {
            return false;
        }

        $configured = config('bilingual-core.enable_activity_log');

        if (is_bool($configured)) {
            return $configured;
        }

        return class_exists('DgFuadmhnr\\FilamentAuditTrail\\AuditTrailPlugin');
    }

    /**
     * @param  array<string, mixed>  $properties
     */
    protected static function recordOptionalActivity(Model $model, string $event, array $properties): void
    {
        $logger = activity()
            ->performedOn($model)
            ->event($event)
            ->withProperties($properties);

        if (auth()->check()) {
            $logger->causedBy(auth()->user());
        }

        if (class_exists('DgFuadmhnr\\FilamentAuditTrail\\Support\\SetActivityContextTap')) {
            $logger->tap(function ($activity) use ($event, $model): void {
                app('DgFuadmhnr\\FilamentAuditTrail\\Support\\SetActivityContextTap')(
                    $activity,
                    $event,
                    $model
                );
            });
        }

        $logger->log($event);
    }
}
