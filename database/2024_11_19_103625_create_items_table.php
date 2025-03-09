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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('item_code', 15);
            $table->string('item_name', 45);
            $table->string('item_description');
            $table->decimal('tax_id', 5, 2);
            $table->decimal('price', 15, 2);
            $table->string('unit_id', 4);
            $table->string('group_id', 4);
            $table->string('location_id', 4);
            $table->string('status', 8);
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
        Schema::dropIfExists('items');
    }
};
