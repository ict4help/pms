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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 45)->unique();
            $table->string('vatnr', 45)->unique();
            $table->string('cuinr', 45)->unique();
            $table->string('cifnr', 45)->unique();
            $table->string('phonenumber', 19);
            $table->string('email', 45)->unique();
            $table->unsignedInteger('country_id');
            $table->string('city', 45);
            $table->string('zip', 15);
            $table->string('county', 45);
            $table->string('address', 150);
            $table->string('bank_name', 45);
            $table->string('bank_account', 45);
            $table->string('website', 150);
            $table->string('status', 7);
            $table->string('billing_country', 45);
            $table->string('billing_county', 45);
            $table->string('billing_address', 150);
            $table->string('billing_city', 45);            
            $table->string('billing_zip', 15);            
            $table->string('longitude', 18);
            $table->string('latitude', 18);
            $table->unsignedInteger('default_currency');
            $table->string('currency_position', 6);
            $table->string('license_key', 45);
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
        Schema::dropIfExists('customers');
    }
};
