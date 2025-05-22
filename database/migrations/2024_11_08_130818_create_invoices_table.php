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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('company_id', 4);
            $table->string('supplier_id', 4);
            $table->string('customer_id', 4);
            $table->string('project_id', 4);
            $table->string('invoice_number', 10)->unique();
            $table->string('status', 15);
            $table->decimal('paid', 15, 2);
            $table->string('invoicedate', 19);
            $table->string('duedate', 19);
            $table->string('typecode', 4);
            $table->string('descriptioncode', 4);            
            $table->string('assigned_to', 19);
            $table->string('item_id', 4);
            $table->decimal('subtotal', 15, 2);
            $table->decimal('total', 15, 2);
            $table->text('note');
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
        Schema::dropIfExists('invoices');
    }
};
