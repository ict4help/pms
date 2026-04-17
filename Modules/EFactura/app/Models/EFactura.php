<?php

namespace Modules\Efactura\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Efactura\Database\Factories\EfacturaFactory;
use App\Models\Permission;
use Auth;

class Efactura extends Model
{
    use HasFactory, HasTeamScope;

    protected $table = 'efacturas';
    protected $fillable = [];

    public static function boot()
    {
        parent::boot();

        Efactura::observe(new \App\Observers\UserActionsObserver);
    }

    /*public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 55)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 55)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }*/
}
