<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Supplier extends Model
{
    use HasTeamScope;
    //
    protected $table = 'suppliers';
    protected $fillable = ['name', 'vatnr', 'cuinr', 'cifnr', 'country_id', 'county', 'city', 'zip', 'address', 'bank_name', 'bank_account', 'capital_stock', 'phone', 'email', 'status', 'term', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Supplier::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function countryName()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function supplierUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function supplierUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
