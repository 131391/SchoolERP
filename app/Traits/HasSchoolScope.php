<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasSchoolScope
{
    public static function bootHasSchoolScope(): void
    {
        static::creating(function ($model): void {
            if (! isset($model->school_id) && get_school_id()) {
                $model->school_id = get_school_id();
            }
        });

        static::addGlobalScope('school', function (Builder $query): void {
            if (get_school_id()) {
                $query->where($query->getModel()->getTable().'.school_id', get_school_id());
            }
        });
    }

    public function scopeForSchool(Builder $query, ?int $schoolId = null): Builder
    {
        $schoolId ??= get_school_id();

        if (! $schoolId) {
            return $query;
        }

        return $query->where($query->getModel()->getTable().'.school_id', $schoolId);
    }
}
