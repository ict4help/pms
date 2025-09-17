<?php

namespace App\Traits;

use App\Models\User;

trait HasTeamScope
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
}
