<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Customer extends Model
{
    //
    protected $table = 'customers';
    protected $fillable = ['name', 'vatnr', 'cuinr', 'cifnr', 'phonenumber', 'email', 'country_id', 'city', 'zip', 'county', 'address', 'bank_name', 'bank_account', 'website', 'status', 'billing_country', 'billing_county', 'billing_address', 'billing_city', 'billing_zip', 'longitude', 'latitude', 'default_currency', 'currency_position', 'license_key', 'term', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Customer::observe(new \App\Observers\UserActionsObserver);
    }

    public function countryName()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function customerCurrency()
    {
        return $this->belongsTo(Currency::class, 'default_currency');
    }

    public function customerUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function customerUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 14)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 14)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
