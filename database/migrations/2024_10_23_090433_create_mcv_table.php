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
        Schema::create('mcv', function (Blueprint $table) {
            $table->id();
            $table->string('controller', 45)->unique();
            $table->string('model', 45)->unique();
            $table->string('view', 45)->unique();
            $table->string('table', 45)->unique();
            $table->string('status', 4)->default('N/A');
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
        Schema::dropIfExists('mcv');
    }
};
