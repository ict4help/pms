<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Auth;

class EmailLog extends Model
{
    //
    protected $table = 'email_logs';
    protected $fillable = ['to_email', 'subject', 'status', 'sent_at'];

    public static function boot()
    {
        parent::boot();

        EmailLog::observe(new \App\Observers\UserActionsObserver);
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
