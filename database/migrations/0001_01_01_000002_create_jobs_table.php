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
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue', 45)->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->string('reserved_at')->nullable();
            $table->string('available_at');
            $table->string('created_at');
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id', 10)->primary();
            $table->string('name');
            $table->unsignedInteger('total_jobs');
            $table->unsignedInteger('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->string('cancelled_at')->nullable();
            $table->string('created_at');
            $table->string('finished_at')->nullable();
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid', 100)->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->string('failed_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('failed_jobs');
    }
};
