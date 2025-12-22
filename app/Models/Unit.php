<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Unit extends Model
{
    use HasTeamScope;
    //
    protected $table = 'units';
    protected $fillable = ['unitname', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Unit::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function unitUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function unitUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
