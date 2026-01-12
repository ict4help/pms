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
        Schema::create('mod_license_modules', function (Blueprint $table) {
            $table->id();
            $table->string('license_key', 45)->unique();
            $table->string('module_name', 45);
            $table->string('module_version', 45);
            $table->string('domain', 100)->unique();
            $table->string('client', 100)->unique();
            $table->string('status', 8);
            $table->string('end_date', 19);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mod_license_modules');
    }
};
