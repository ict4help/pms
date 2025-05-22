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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('vatnr', 20);
            $table->string('cuinr', 20);
            $table->string('cifnr', 20);            
            $table->string('country', 45);
            $table->string('county', 45);
            $table->string('city', 45);
            $table->string('zip', 45);
            $table->string('address', 255);
            $table->string('bank_name', 45);
            $table->string('bank_account', 45);            
            $table->string('capital_stock', 15);
            $table->string('phone', 19);
            $table->string('email', 45);
            $table->string('status', 8);
            $table->text('term');
            $table->string('created_by', 4);
            $table->string('updated_by', 4);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
