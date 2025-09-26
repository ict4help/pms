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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 45)->unique();
            $table->string('vatnr', 20)->unique();
            $table->string('cuinr', 20)->unique();
            $table->string('cifnr', 20)->unique();
            $table->string('phonenumber', 19);
            $table->string('country_id', 45);
            $table->string('city', 45);
            $table->string('zip', 15);
            $table->string('email', 45);
            $table->string('county', 45);
            $table->string('address', 150);
            $table->string('bank_name', 45);
            $table->string('bank_account', 45);
            $table->string('website', 150);
            $table->unsignedInteger('default_currency');
            $table->string('status', 7);
            $table->text('note')->nullable();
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
        Schema::dropIfExists('companies');
    }
};
