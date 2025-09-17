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
}
