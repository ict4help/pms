<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Command extends Model
{
    //
    protected $table = 'commands';
    protected $fillable = [];

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 46)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 46)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
