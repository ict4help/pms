<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Application extends Model
{
    use HasTeamScope;
    //
    protected $table = 'applications';
    protected $fillable = ['name', 'modelname', 'status', 'haschild', 'appparent_id', 'approute', 'apptable', 'appicon', 'appposition', 'task', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Application::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeEnabled($query)
    {
        return $query->where('status', 'Enabled');
    }

    public function scopeTask($query)
    {
        return $query->where('task', 'YES');
    }

    public function appParentName()
    {
        return $this->belongsTo(Application::class, 'appparent_id');
    }

    public function applicationUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function applicationUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function permissions()
    {
        return $this->hasMany(Permission::class, 'app_id');
    }
}
