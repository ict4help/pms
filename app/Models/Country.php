<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Country extends Model
{
    //
    protected $table = 'countries';
    protected $fillable = ['countrycodeshort', 'countrycodelong', 'shortname', 'longname', 'codecaen', 'phonecode', 'urlsuffix', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Country::observe(new \App\Observers\UserActionsObserver);
    }

    public function countryUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function countryUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
