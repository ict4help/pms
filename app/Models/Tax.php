<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Tax extends Model
{
    use HasTeamScope;
    //
    protected $table = 'taxes';
    protected $fillable = ['taxname', 'taxrate', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Tax::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function taxUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function taxUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
