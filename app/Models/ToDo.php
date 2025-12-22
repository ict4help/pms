<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class ToDo extends Model
{
    use HasTeamScope;
    //
    protected $table = 'todos';
    protected $fillable = ['title', 'duedate', 'status', 'description', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        ToDo::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id());
    }

    public function todoUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function todoUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
