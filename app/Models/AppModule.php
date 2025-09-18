<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class AppModule extends Model
{
    use HasTeamScope;
    //
    protected $table = 'appmodules';
    protected $fillable = ['appname', 'modulename', 'status', 'moduleversion', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        AppModule::observe(new \App\Observers\UserActionsObserver);
    }

    public function moduleUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function moduleUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
