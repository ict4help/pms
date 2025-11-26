<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use App\Models\User;

/*trait HasTeamScope
{
    //
    protected static function bootHasTeamScope()
    {
        static::addGlobalScope('team', function ($builder) {
            if ($user = auth()->user()) {
                $builder->whereHas('creator', function ($q) use ($user) {
                    $q->where('team_id', $user->team_id);
                });
            }
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}*/

/*trait HasTeamScope
{
    protected static function bootHasTeamScope()
    {
        static::addGlobalScope('team', function ($builder) {
            // Apply only to SELECT queries
            if ($builder->getQuery()->columns === null) {
                if ($user = auth()->user()) {
                    $builder->whereHas('creator', function ($q) use ($user) {
                        $q->where('team_id', $user->team_id);
                    });
                }
            }
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}*/

trait HasTeamScope
{
    protected static function bootHasTeamScope()
    {
        // 1. TEAM FILTER FOR SELECT QUERIES
        static::addGlobalScope('team', function (Builder $builder) {
            $user = auth()->user();

            if (!$user) {
                return; // no filter if no user
            }

            // Apply ONLY on SELECT queries
            if ($builder->getQuery()->columns !== null) {
                return;
            }

            // Filter: me OR anyone from my team
            $builder->where(function ($q) use ($user) {
                $q->where('created_by', $user->id)
                  ->orWhereHas('creator', function ($q2) use ($user) {
                      $q2->where('team_id', $user->team_id);
                  });
            });
        });

        // 2. AUTOMATIC created_by ON CREATE
        static::creating(function ($model) {
            if ($user = auth()->user()) {
                if ($model->fillable && in_array('created_by', $model->getFillable())) {
                    $model->created_by = $user->id;
                } elseif (property_exists($model, 'created_by') || $model->getConnection()->getSchemaBuilder()->hasColumn($model->getTable(), 'created_by')) {
                    $model->created_by = $user->id;
                }
            }
        });
    }

    // Creator relation
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
