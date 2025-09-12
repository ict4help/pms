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
        Schema::create('creditnoteitems', function (Blueprint $table) {
            $table->id();
            $table->string('creditnote_id');
            $table->integer('item_id');
            $table->string('item_code', 15);
            $table->integer('tax_id');
            $table->decimal('price', 15, 2);
            $table->integer('unit_id');
            $table->integer('qty');
            $table->integer('discount');
            $table->decimal('totalnet', 15, 2);
            $table->decimal('totalvat', 15, 2);
            $table->decimal('totalbrut', 15, 2);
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
        Schema::dropIfExists('creditnoteitems');
    }
};
