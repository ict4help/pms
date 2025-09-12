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
            $table->integer('invoice_id');            
            $table->string('creditnotedate', 19);
            $table->integer('typecode');
            $table->integer('descriptioncode');
            $table->decimal('paid', 15, 2);
            $table->string('status', 15);
            $table->text('note');
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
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
