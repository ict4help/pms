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
        Schema::create('invoiceitems', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_id', 4);
            $table->string('item_id', 4);
            $table->string('item_code', 15);
            $table->string('tax_id', 5);
            $table->decimal('price', 15, 2);
            $table->string('unit_id', 4);
            $table->string('qty', 15);
            $table->string('discount', 5);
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
        Schema::dropIfExists('invoiceitems');
    }
};
