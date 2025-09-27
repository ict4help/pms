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
            $table->string('item_code', 45)->unique();
            $table->string('item_name', 45)->unique();            
            $table->decimal('tax_id', 5, 2);
            $table->decimal('price', 15, 2);
            $table->unsignedInteger('unit_id');
            $table->unsignedInteger('group_id');
            $table->unsignedInteger('location_id');
            $table->text('item_description');
            $table->string('status', 8);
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
        Schema::dropIfExists('items');
    }
};
