<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class General extends Model
{
    use HasTeamScope;
    //
    protected $table = 'generals';
    protected $fillable = ['appname', 'appstatus', 'license', 'cron_secret_key', 'cron_job_status', 'imgheight', 'imgwidth', 'showregpage', 'sitepath', 'showdoc', 'showdescr', 'show_site_logo', 'show_customer_term', 'show_invoice_note', 'show_creditnote_note', 'show_company_term', 'show_company_note', 'show_supplier_term', 'show_project_term', 'menustylesheetshowstatus', 'menustylesheetshow', 'menustylesheetnotshow', 'ordersubmenuby', 'ordersubmenuas', 'timezone', 'licenseapp', 'licenseserverpath', 'cronjobartisancommandstatus', 'cronjobupdateclearcommandstatus', 'appversion', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        General::observe(new \App\Observers\UserActionsObserver);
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
