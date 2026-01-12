<?php

namespace Modules\License\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasTeamScope;
use App\Models\User;
use Auth;

class LicenseModule extends Model
{
    use HasFactory, HasTeamScope;

    protected $table = 'mod_license_licensemodules';
    protected $fillable = ['license_key', 'module_name', 'module_version', 'domain', 'client', 'status', 'end_date', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        LicenseModule::observe(new \App\Observers\UserActionsObserver);
    }

    public function licensemoduleUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function licensemoduleUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
