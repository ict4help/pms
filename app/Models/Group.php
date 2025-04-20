<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Group extends Model
{
    //
    protected $table = 'groups';
    protected $fillable = ['group_name', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Group::observe(new \App\Observers\UserActionsObserver);
    }

    public function groupUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 34)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 34)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
