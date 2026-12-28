<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Supplier invoices, their lines and the payments made against them. Safe to run again. */
class CreateSupplierInvoices extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('supplier_invoices')) {
            Schema::create('supplier_invoices', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('supplier_id')->index();
                $table->string('payment_method', 20);
                $table->date('due_date');
                $table->decimal('total', 14, 2);
                $table->text('notes')->nullable();
                $table->timestamp('cancelled_at')->nullable();
                $table->string('created_by');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('supplier_invoice_items')) {
            Schema::create('supplier_invoice_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('supplier_invoice_id')->index();
                $table->unsignedBigInteger('product_id');
                // The name as it was when the invoice was made
                $table->string('product_name', 500);
                $table->decimal('price', 12, 2);
                $table->unsignedInteger('quantity');
                $table->decimal('line_total', 14, 2);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('supplier_payments')) {
            Schema::create('supplier_payments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('supplier_invoice_id')->index();
                $table->decimal('amount', 14, 2);
                $table->date('paid_at');
                $table->string('note')->nullable();
                $table->string('recorded_by');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('supplier_payments');
        Schema::dropIfExists('supplier_invoice_items');
        Schema::dropIfExists('supplier_invoices');
    }
}
