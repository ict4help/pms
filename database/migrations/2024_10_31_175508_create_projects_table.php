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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name', 45);
            $table->unsignedInteger('customer_id');
            $table->unsignedInteger('assigned_to');
            $table->string('billingtype', 45);
            $table->unsignedInteger('pvalue');
            $table->unsignedInteger('ehours');
            $table->string('start_date', 19);
            $table->string('end_date', 19);
            $table->string('stage', 15);
            $table->string('status', 8);
            $table->text('description');
            $table->string('project_terms');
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
        Schema::dropIfExists('projects');
    }
};
