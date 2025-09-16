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
        Schema::create('creditnotes', function (Blueprint $table) {
            $table->id();
            $table->string('creditnote_number', 20)->unique(); 
            $table->unsignedInteger('invoice_id');            
            $table->string('creditnotedate', 19);
            $table->unsignedInteger('typecode');
            $table->unsignedInteger('descriptioncode');
            $table->string('status', 20);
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
        Schema::dropIfExists('creditnotes');
    }
};
