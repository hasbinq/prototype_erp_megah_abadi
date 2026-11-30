<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Materials Management: PR, PO, dokumen material (GR/GI), lot stok, invoice.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_requisitions', function (Blueprint $table) {
            $table->id();
            $table->string('number', 12)->unique();
            $table->foreignId('material_id')->constrained();
            $table->decimal('qty', 14, 3);
            $table->string('uom', 5);
            $table->date('delivery_date');
            $table->string('purchasing_group', 3)->default('B01');
            $table->foreignId('production_order_id')->nullable()->comment('sumber kebutuhan (I2)');
            $table->string('status', 12)->default('OPEN')->comment('OPEN, ORDERED');
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 12)->unique();
            $table->foreignId('vendor_id')->constrained();
            $table->date('doc_date');
            $table->string('purch_org', 4)->default('1000');
            $table->string('purch_group', 3)->default('B01');
            $table->string('company_code', 4)->default('1000');
            $table->decimal('net_value', 18, 2)->default(0);
            $table->string('status', 20)->default('OPEN')->comment('OPEN, PARTIAL, RECEIVED, INVOICED, PAID');
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('item_no');
            $table->foreignId('material_id')->constrained();
            $table->foreignId('purchase_requisition_id')->nullable()->constrained();
            $table->decimal('order_qty', 14, 3)->comment('dalam uom pesanan');
            $table->string('order_uom', 5);
            $table->decimal('qty', 14, 3)->comment('dalam uom dasar');
            $table->string('uom', 5);
            $table->decimal('price', 18, 2)->comment('per uom dasar');
            $table->decimal('net_value', 18, 2);
            $table->string('storage_location', 4);
            $table->date('delivery_date');
            $table->decimal('received_qty', 14, 3)->default(0);
            $table->decimal('invoiced_qty', 14, 3)->default(0);
            $table->timestamps();
        });

        Schema::create('material_documents', function (Blueprint $table) {
            $table->id();
            $table->string('number', 12)->unique();
            $table->unsignedSmallInteger('fiscal_year');
            $table->string('movement_type', 3)->comment('101 GR, 261 GI produksi, 601 GI delivery, 561 saldo awal');
            $table->date('posting_date');
            $table->string('ref_type', 20)->nullable()->comment('PO, PRODUCTION_ORDER, DELIVERY');
            $table->unsignedBigInteger('ref_id')->nullable();
            $table->string('header_text')->nullable();
            $table->unsignedBigInteger('fi_document_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        Schema::create('material_document_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_document_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('item_no');
            $table->foreignId('material_id')->constrained();
            $table->string('movement_type', 3);
            $table->decimal('qty', 14, 3);
            $table->string('uom', 5);
            $table->string('storage_location', 4);
            $table->string('lot_number', 20)->nullable();
            $table->decimal('amount', 18, 2);
            $table->foreignId('purchase_order_item_id')->nullable()->constrained();
            $table->timestamps();
        });

        Schema::create('stock_lots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained();
            $table->string('storage_location', 4);
            $table->string('lot_number', 20)->unique();
            $table->decimal('qty', 14, 3)->default(0);
            $table->decimal('initial_qty', 14, 3)->default(0);
            $table->foreignId('material_document_id')->nullable()->constrained();
            $table->unsignedBigInteger('production_order_id')->nullable()->comment('SPK asal lot FG/SC');
            $table->unsignedBigInteger('purchase_order_id')->nullable();
            $table->decimal('weight_gram', 12, 3)->nullable();
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('number', 12)->unique();
            $table->string('type', 5)->comment('MIRO = invoice logistik, FB60 = invoice non-stok');
            $table->foreignId('vendor_id')->constrained();
            $table->foreignId('purchase_order_id')->nullable()->constrained();
            $table->date('invoice_date');
            $table->date('posting_date');
            $table->string('reference')->nullable();
            $table->string('text')->nullable();
            $table->decimal('net_amount', 18, 2);
            $table->decimal('tax_amount', 18, 2);
            $table->decimal('gross_amount', 18, 2);
            $table->unsignedBigInteger('fi_document_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('item_no');
            $table->foreignId('purchase_order_item_id')->nullable()->constrained();
            $table->foreignId('material_id')->nullable()->constrained();
            $table->decimal('qty', 14, 3)->nullable();
            $table->decimal('amount', 18, 2);
            $table->string('gl_account', 10);
            $table->string('cost_center', 10)->nullable();
            $table->string('text')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['invoice_items', 'invoices', 'stock_lots', 'material_document_items', 'material_documents',
            'purchase_order_items', 'purchase_orders', 'purchase_requisitions'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
