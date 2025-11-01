<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Team extends Model
{
    // use HasTeamScope; // We don't use it since Superadmin need to see all teams records for setup user Team

    protected $table = 'teams';
    protected $fillable = ['name', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Team::observe(new \App\Observers\UserActionsObserver);
    }

    public function teamUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function teamUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function roleUpdatedUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
