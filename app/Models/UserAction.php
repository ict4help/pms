<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Auth;

class UserAction extends Model
{
    //
    protected $table = 'user_actions';
    protected $fillable = ['action', 'app_table', 'model_id', 'ip', 'user_id', 'user_name'];

    public function useractionUserName()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function isAdmin() {

        $userperm = User::where('id', Auth::user()->id)->where('role_id', 1)->value('id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = User::where('id', Auth::user()->id)->where('role_id', 2)->value('id');

        return $userperm == Auth::user()->id;
    }
}
