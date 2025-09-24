<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use Auth;

class EmailLog extends Model
{
    use HasTeamScope;
    //
    protected $table = 'email_logs';
    protected $fillable = ['to_email', 'subject', 'status', 'sent_at', 'created_by'];

    public static function boot()
    {
        parent::boot();

        EmailLog::observe(new \App\Observers\UserActionsObserver);
    }

    public function emaillogUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
