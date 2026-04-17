<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Role extends Model
{
    // use HasTeamScope;
    //
    protected $table = 'roles';
    protected $fillable = ['rolename', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Role::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeRole($query)
    {
        return $query->where('id', auth()->user()->role_id)->orWhere('id', 3);
    }

    public function roleUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function roleUpdatedUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
