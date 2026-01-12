<?php

namespace Modules\License\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\License\Database\Factories\LicenseFactory;
use App\Traits\HasTeamScope;
use App\Models\LicenseModule;
use App\Models\User;
use Auth;

class LicenseApp extends Model
{
    use HasFactory, HasTeamScope;

    protected $table = 'mod_license_licenseapps';
    protected $fillable = ['license_key', 'app_version', 'domain', 'client', 'status', 'end_date', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        LicenseApp::observe(new \App\Observers\UserActionsObserver);
    }

    /*public function licenseappModule()
    {
        return $this->hasMany(LicenseModule::class);
    }*/

    public function licenseappUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function licenseappUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
