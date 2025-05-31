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
            $table->string('name', 45)->nullable();
            $table->string('vatnr', 20)->nullable();
            $table->string('cuinr', 20)->nullable();
            $table->string('cifnr', 20)->nullable();
            $table->string('phonenumber', 19)->nullable();
            $table->string('email', 45);
            $table->string('country_id', 45)->nullable();
            $table->string('city', 45)->nullable();
            $table->string('zip', 15)->nullable();
            $table->string('county', 45)->nullable();
            $table->string('address', 150)->nullable();
            $table->string('bank_name', 45)->nullable();
            $table->string('bank_account', 45)->nullable();
            $table->string('website', 150)->nullable();
            $table->string('status', 7)->nullable();
            $table->string('billing_country', 45)->nullable();
            $table->string('billing_county', 45)->nullable();
            $table->string('billing_address', 150);
            $table->string('billing_city', 45)->nullable();            
            $table->string('billing_zip', 15)->nullable();            
            $table->string('longitude', 18)->nullable();
            $table->string('latitude', 18)->nullable();
            $table->string('default_currency', 4)->nullable();
            $table->string('currency_position', 6)->nullable();
            $table->string('license_key', 45)->nullable();
            $table->text('term')->nullable();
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
        Schema::dropIfExists('customers');
    }
};
