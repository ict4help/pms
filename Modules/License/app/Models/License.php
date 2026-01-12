<?php

namespace Modules\License\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\License\Database\Factories\LicenseFactory;
use App\Traits\HasTeamScope;
use App\Models\User;
use Auth;

class License extends Model
{
    use HasFactory, HasTeamScope;

    protected $table = 'mod_licenses';
    protected $fillable = ['created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        License::observe(new \App\Observers\UserActionsObserver);
    }

    public function licenseModule()
    {
        return $this->hasMany(LicenseAppModule::class);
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
