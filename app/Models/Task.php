<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Task extends Model
{
    //
    protected $table = 'tasks';
    protected $fillable = ['subject', 'start_date', 'end_date', 'priority', 'related_app', 'related_app_content', 'assigned_to', 'activity', 'status', 'note', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Task::observe(new \App\Observers\UserActionsObserver);
    }

    public function taskUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function taskUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function taskAssigned()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function taskAppName()
    {
        return $this->belongsTo(Application::class, 'related_app');
    }

    public function taskRelatedAppName()
    {
        return $this->belongsTo(Application::class, 'related_app_content');
    }

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 24)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 24)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
