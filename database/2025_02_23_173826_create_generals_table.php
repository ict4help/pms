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
            $table->string('appname', 50)->nullable();
            $table->string('license', 100)->nullable();
            $table->string('imgheight', 5);
            $table->string('imgwidth', 5);
            $table->string('sitepath', 100);
            $table->string('showdoc', 3);
            $table->string('showdescr', 3);
            $table->longText('googleanalytic')->nullable();
            $table->string('googleanalyticstatus', 8)->nullable();
            $table->string('created_by', 4);
            $table->string('updated_by', 4)->nullable();
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('generals')->insert(
            array(
                'appname' => 'Project Management System',
                'imgheight' => '40',
                'imgwidth' => '90',
                'sitepath' => 'https://allinsidemarket.eu',
                'showdoc' => 'YES',
                'showdescr' => 'YES',
                'googleanalyticstatus' => 'Disabled',
                'created_by' => '1',
                'created_at' => Now()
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
