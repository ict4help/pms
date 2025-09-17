<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Permission extends Model
{
    //
    protected $table = 'permissions';
    protected $fillable = ['user_id', 'app_id', 'app_write', 'app_read', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Permission::observe(new \App\Observers\UserActionsObserver);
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

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 43)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 43)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
