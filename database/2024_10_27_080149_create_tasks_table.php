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
            $table->string('related_app', 4);
            $table->string('related_app_content', 4);
            $table->string('assigned_to', 4);
            $table->string('activity', 19);
            $table->string('status', 8);
            $table->text('note');
            $table->string('created_by', 4);
            $table->string('updated_by', 4)->nullable();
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
