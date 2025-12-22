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
            $table->string('name', 100)->unique();
            $table->string('vatnr', 45)->unique();
            $table->string('cuinr', 45)->unique();
            $table->string('cifnr', 45)->unique();            
            $table->unsignedInteger('country_id');
            $table->string('county', 45);
            $table->string('city', 45);
            $table->string('zip', 45);
            $table->string('address', 100);
            $table->string('bank_name', 45);
            $table->string('bank_account', 45);            
            $table->unsignedInteger('capital_stock');
            $table->string('phone', 19);
            $table->string('email', 45);
            $table->string('status', 8);
            $table->text('term')->nullable();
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
        Schema::dropIfExists('suppliers');
    }
};
