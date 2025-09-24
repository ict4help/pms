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
            $table->unsignedInteger('company_id');
            $table->unsignedInteger('supplier_id');
            $table->unsignedInteger('customer_id');
            $table->unsignedInteger('project_id');
            $table->string('invoice_number', 20)->unique();
            $table->string('status', 15);
            $table->decimal('paid', 15, 2);
            $table->string('invoicedate', 19);
            $table->string('duedate', 19);
            $table->string('typecode', 4);
            $table->string('descriptioncode', 4);            
            $table->unsignedInteger('assigned_to');
            $table->unsignedInteger('item_id');
            $table->string('efactura_status', 6);// values: SENT | UNSENT
            $table->string('efactura_anafid', 45); // ANAF ID if sent
            $table->text('note');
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
        Schema::dropIfExists('invoices');
    }
};
