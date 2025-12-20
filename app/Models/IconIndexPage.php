<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class IconIndexPage extends Model
{
    // use HasTeamScope;
    //
    protected $table = 'icons';
    protected $fillable = ['iconcode'];

    public static function boot()
    {
        parent::boot();

        IconIndexPage::observe(new \App\Observers\UserActionsObserver);
    }
}
