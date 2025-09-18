<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class MCV extends Model
{
    use HasTeamScope;
    //
    protected $table = 'mcv';
    protected $fillable = ['controller', 'model', 'view', 'table', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        MCV::observe(new \App\Observers\UserActionsObserver);
    }

    public function mcvUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function mcvUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
