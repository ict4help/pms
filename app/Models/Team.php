<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Team extends Model
{
    //
    protected $table = 'teams';
    protected $fillable = ['teamname', 'created_by', 'updated_by'];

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

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 40)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 40)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
