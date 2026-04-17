<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Currency extends Model
{
    // use HasTeamScope;
    //
    protected $table = 'currencies';
    protected $fillable = ['currencysymbol', 'currencyname', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Currency::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function currencyUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function currencyUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
