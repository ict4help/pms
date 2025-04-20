<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Supplier extends Model
{
    //
    protected $table = 'suppliers';
    protected $fillable = ['name', 'vatnr', 'cuinr', 'cifnr', 'country', 'county', 'city', 'zip', 'address', 'bank_name', 'bank_account', 'capital_stock', 'phone', 'email', 'status', 'term', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Supplier::observe(new \App\Observers\UserActionsObserver);
    }

    /*public function countryName()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }*/

    public function supplierUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function supplierUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 37)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 37)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
