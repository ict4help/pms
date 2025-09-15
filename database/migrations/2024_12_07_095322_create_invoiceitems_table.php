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
            $table->integer('invoice_id', 4);
            $table->integer('item_id', 4);
            $table->string('item_code', 15);
            $table->integer('tax_id', 5);
            $table->decimal('price', 15, 2);
            $table->integer('unit_id', 4);
            $table->integer('qty');
            $table->integer('discount', 5);
            $table->decimal('totalnet', 15, 2);
            $table->decimal('totalvat', 15, 2);
            $table->decimal('totalbrut', 15, 2);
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
