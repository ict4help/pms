<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class ItemLocation extends Model
{
    use HasTeamScope;
    //
    protected $table = 'itemlocations';
    protected $fillable = ['itemlocation_name', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        ItemLocation::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function itemlocationUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function itemlocationUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
