<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Application extends Model
{
    //
    protected $table = 'applications';
    protected $fillable = ['name', 'status', 'haschild', 'appparent_id', 'approute', 'apptable', 'appicon', 'appposition', 'task', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Application::observe(new \App\Observers\UserActionsObserver);
    }

    public function appParentName()
    {
        return $this->belongsTo(Application::class, 'appparent_id');
    }

    public function applicationUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function applicationUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 2)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 2)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
