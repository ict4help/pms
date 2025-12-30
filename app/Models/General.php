<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class General extends Model
{
    // use HasTeamScope; // We don't use it since in sidebarleft blade we use General instead DB::table('general') and any User outside of the Team of the General table creator will not fetch the data to show correct the page.
    // If we want to use the HasTeamScope then change in sidebarleft the General with DB::table('general'), but not needed since the General blade is accesible only by the SuperAdmin, so no Team used.
    protected $table = 'generals';
    protected $fillable = ['appname', 'appstatus', 'recaptchastatus', 'license', 'cron_secret_key', 'cron_job_status', 'imgheight', 'imgwidth', 'showregpage', 'sitepath', 'showdoc', 'showdescr', 'show_site_logo', 'show_customer_term', 'show_invoice_note', 'show_creditnote_note', 'show_company_term', 'show_company_note', 'show_supplier_term', 'show_project_term', 'showsidebar', 'ordersubmenuby', 'ordersubmenuas', 'timezone', 'licenseapp', 'licenseserverpath', 'cronjobartisancommandstatus', 'cronjobupdateclearcommandstatus', 'appversion', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        General::observe(new \App\Observers\UserActionsObserver);
    }

    public function isEnabled(string $feature): bool
    {
        return $this->{$feature} === 'YES';
    }

    public function generalUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function generalUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
