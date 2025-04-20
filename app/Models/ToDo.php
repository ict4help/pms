<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class ToDo extends Model
{
    //
    protected $table = 'todos';
    protected $fillable = ['title', 'duedate', 'status', 'description', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        ToDo::observe(new \App\Observers\UserActionsObserver);
    }

    public function todoUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function todoUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 45)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 45)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
