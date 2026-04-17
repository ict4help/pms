<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use App\Models\User;

trait HasTeamScope
{
    protected static function bootHasTeamScope()
    {
        static::addGlobalScope('team', function (Builder $builder) {

            $user = auth()->user();

            // If no user or if is SuperAdmin, apply no filter, so SuperAdmin see all records
            if (!$user || $user->role_id == 1) {
                return;
            }

            /*if (!$user) {
                return;
            }*/

            $model = $builder->getModel();

            // The scope runs only for tables that contain team_id
            if (!\Schema::hasColumn($model->getTable(), 'team_id')) {
                return;
            }

            // Filter all records by the user's team_id
            $builder->where($model->getTable().'.team_id', $user->team_id);
        });

        static::creating(function ($model) {

            $user = auth()->user();

            // If no user or if is SuperAdmin, apply no filter, so SuperAdmin see all records
            if (!$user || $user->role_id == 1) {
                return;
            }

            /*if (!$user) {
                return;
            }*/

            if (\Schema::hasColumn($model->getTable(), 'team_id')) {
                $model->team_id = $user->team_id;
            }
        });
    }
}
