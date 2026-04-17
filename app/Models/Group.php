<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Group extends Model
{
    use HasTeamScope;
    //
    protected $table = 'groups';
    protected $fillable = ['group_name', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Group::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function groupUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function groupUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
