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
        Schema::create('appmodules', function (Blueprint $table) {
            $table->id();
            $table->string('appname', 45)->unique();
            $table->string('modulename', 45)->unique();
            $table->string('status', 8);
            $table->string('moduleversion', 45);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('appmodules')->insert(
            array(
                [
                'appname' => 'eFactura',
                'modulename' => 'eFactura',
                'status' => 'Enabled',
                'moduleversion' => '2.2.0',
                'created_by' => '1',
                'updated_by' => '1',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
            )
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appmodules');
    }
};
