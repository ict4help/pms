<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Currency extends Model
{
    //
    protected $table = 'currencies';
    protected $fillable = ['currencysymbol', 'currencyname', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Currency::observe(new \App\Observers\UserActionsObserver);
    }

    public function currencyUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function currencyUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 22)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 22)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
