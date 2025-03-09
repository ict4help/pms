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
        Schema::create('settings', function (Blueprint $table) {
            $table->id()->unique();
            $table->string('appname', 45)->nullable();
            $table->string('license', 100)->nullable();
            $table->string('created_by', 4);
            $table->string('updated_by', 4)->nullable();

            $table->timestamps();
        });

        // Insert some stuff
        DB::table('settings')->insert(
            array(
                'appname' => 'Dashboard',
                'license' => '',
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
        Schema::dropIfExists('settings');
    }
};
