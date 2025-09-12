<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class General extends Model
{
    protected $table = 'generals';
    protected $fillable = ['appname', 'license', 'cron_secret_key', 'cron_job_status', 'imgheight', 'imgwidth', 'showregpage', 'sitepath', 'showdoc', 'showdescr', 'show_site_logo', 'show_customer_term', 'show_invoice_note', 'show_company_term', 'show_company_note', 'show_supplier_term', 'show_project_term', 'menustylesheetshowstatus', 'menustylesheetshow', 'menustylesheetnotshow', 'timezone', 'licenseapp', 'licenseserverpath', 'cronjobartisancommandstatus', 'cronjobupdateclearcommandstatus', 'appversion', 'created_by', 'updated_by'];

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

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 48)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 48)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
