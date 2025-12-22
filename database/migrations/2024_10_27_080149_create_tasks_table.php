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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('subject', 45);
            $table->string('start_date', 19);
            $table->string('end_date', 19);
            $table->string('priority', 8);
            $table->unsignedInteger('related_app');
            $table->unsignedInteger('related_app_content');
            $table->unsignedInteger('assigned_to');
            $table->string('activity', 19);
            $table->string('status', 8);
            $table->text('note');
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
        Schema::dropIfExists('tasks');
    }
};
