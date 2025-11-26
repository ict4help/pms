<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('generals', function (Blueprint $table) {
            $table->id();
            $table->string('appname', 50);
            $table->string('appstatus', 45);
            $table->string('recaptchastatus', 8);
            $table->string('license', 100);
            $table->string('cron_secret_key', 45);
            $table->string('cron_job_status', 8);
            $table->unsignedInteger('imgheight');
            $table->unsignedInteger('imgwidth');
            $table->string('showregpage', 3);
            $table->string('sitepath', 100);
            $table->string('showdoc', 3);
            $table->string('showdescr', 3);
            $table->string('show_site_logo', 3);
            $table->string('show_customer_term', 3);
            $table->string('show_invoice_note', 3);
            $table->string('show_creditnote_note', 3);
            $table->string('show_company_term', 3);
            $table->string('show_company_note', 3);
            $table->string('show_supplier_term', 3);
            $table->string('show_project_term', 3);            
            $table->string('menustylesheetshowstatus', 8);
            $table->longText('menustylesheetshow');
            $table->longText('menustylesheetnotshow');
            $table->string('ordersubmenuby', 45);
            $table->string('ordersubmenuas', 4);
            $table->string('timezone', 45);
            $table->string('licenseserverpath', 100);
            $table->string('licenseapp', 45);
            $table->string('cronjobartisancommandstatus', 3);
            $table->string('cronjobupdateclearcommandstatus', 3);
            $table->string('appversion', 45);            
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('generals')->insert(
            array(
                'appname' => 'Project Management System',
                'appstatus' => 'Disabled',
                'recaptchastatus' => 'Disabled',
                'license' => '0',
                'cron_secret_key' => Str::random(45),
                'cron_job_status' => 'Disabled',
                'imgheight' => '40',
                'imgwidth' => '50',
                'showregpage' => 'NO',
                'sitepath' => 'https:/localhost.com',
                'showdoc' => 'YES',
                'showdescr' => 'YES',
                'show_site_logo' => 'NO',
                'show_customer_term' => 'NO',
                'show_invoice_note' => 'NO',
                'show_creditnote_note' => 'NO',
                'show_company_term' => 'NO',
                'show_company_note' => 'NO',
                'show_supplier_term' => 'NO',
                'show_project_term' => 'NO',                
                'menustylesheetshowstatus' => 'Enabled',
                'ordersubmenuby' => 'name',
                'ordersubmenuas' => 'asc',
                'timezone' => 'UTC',
                'licenseserverpath' => 'http://pms.allinsidemarket.eu',
                'licenseapp' => '0',
                'cronjobartisancommandstatus' => 'NO',
                'cronjobupdateclearcommandstatus' => 'NO',               
                'appversion' => '2.1.0',
                'menustylesheetshow' => '<style type="text/css">
                @media (min-width: 768px) {
                #sidebar-nav {
                    width: 240px; /* Wide sidebar */
                    display: block !important; /* Always visible */
                    opacity: 1;
                }

                #sidebar-nav.collapse:not(.show) {
                    width: 240px; /* Prevent hiding on large screens */
                    overflow: visible;
                    opacity: 1;
                }
                }</style>',
                'menustylesheetnotshow' => '<style type="text/css">\n
                @media (min-width: 768px) {
                    #sidebar-nav {
                        width: 240px; /* Wide sidebar */
                        /*display: block !important;*/ /* Always visible */
                        opacity: 1;
                    }

                    #sidebar-nav.collapse:not(.show) {
                        width: 240px; /* Prevent hiding on large screens */
                        overflow: visible;
                        opacity: 1;
                    }
                }</style>',
                'created_by' => '1',
                'updated_by' => '1',
                'created_at' => Now(),
                'updated_at' => Now(),
            )
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('generals');
    }
};
