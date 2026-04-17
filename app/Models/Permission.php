<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Permission extends Model
{
    // use HasTeamScope;
    //
    protected $table = 'permissions';
    protected $fillable = ['user_id', 'app_id', 'app_write', 'app_read', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Permission::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeUserID($query)
    {
        return $query->where('user_id', auth()->id());
    }

    public function permissionAppName()
    {
        return $this->belongsTo(Application::class, 'app_id');
    }

    public function permissionUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function permissionUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function permissionUser()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function application()
    {
        return $this->belongsTo(\App\Models\Application::class, 'app_id');
    }
}
