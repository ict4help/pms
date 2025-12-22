<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Company extends Model
{
    use HasTeamScope;
    //
    protected $table = 'companies';
    protected $fillable = ['name', 'vatnr', 'cuinr', 'cifnr', 'phonenumber', 'country_id', 'city', 'zip', 'email', 'county', 'address', 'bank_name', 'bank_account', 'website', 'status', 'default_currency', 'note', 'term', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Company::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function countryName()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function currencyName()
    {
        return $this->belongsTo(Currency::class, 'default_currency');
    }

    public function companyUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function companyUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
