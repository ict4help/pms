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
            $table->unsignedInteger('invoice_id');
            $table->unsignedInteger('item_id');
            $table->string('item_code', 15);
            $table->unsignedInteger('tax_id');
            $table->decimal('price', 15, 2);
            $table->unsignedInteger('unit_id');
            $table->unsignedInteger('qty');
            $table->unsignedInteger('discount');
            $table->decimal('totalnet', 15, 2);
            $table->decimal('totalvat', 15, 2);
            $table->decimal('totalbrut', 15, 2);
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
        Schema::dropIfExists('invoiceitems');
    }
};
