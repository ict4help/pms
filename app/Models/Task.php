<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Task extends Model
{
    use HasTeamScope;
    //
    protected $table = 'tasks';
    protected $fillable = ['subject', 'start_date', 'end_date', 'priority', 'related_app', 'related_app_content', 'assigned_to', 'activity', 'status', 'note', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Task::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id());
    }

    public function scopeAssigned($query)
    {
        return $query->where('assigned_to', auth()->id());
    }

    public function scopeMineOrAssigned($query)
    {
        return $query->where(function ($q) {$q->mine()->orWhere->assigned();});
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
}
