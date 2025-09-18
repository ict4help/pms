<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class License extends Model
{
    use HasTeamScope;
    //
    protected $table = 'licenses';
    protected $fillable = ['license_key', 'app_version', 'domain', 'client', 'status', 'end_date', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        License::observe(new \App\Observers\UserActionsObserver);
    }

    public function licenseUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function licenseUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
