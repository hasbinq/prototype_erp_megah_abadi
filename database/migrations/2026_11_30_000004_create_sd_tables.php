<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sales & Distribution: sales order, delivery, billing.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 12)->unique();
            $table->string('order_type', 4)->default('OR');
            $table->foreignId('customer_id')->constrained();
            $table->string('sales_org', 4)->default('1000');
            $table->string('dist_channel', 2);
            $table->string('division', 2)->default('00');
            $table->string('cust_reference')->nullable();
            $table->date('doc_date');
            $table->date('req_delivery_date');
            $table->decimal('net_value', 18, 2)->default(0);
            $table->decimal('tax_amount', 18, 2)->default(0);
            $table->string('status', 25)->default('OPEN')
                ->comment('CONFIRMED, WAITING_PRODUCTION, PARTIALLY_DELIVERED, DELIVERED, BILLED, COMPLETED');
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        Schema::create('sales_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_order_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('item_no');
            $table->foreignId('material_id')->constrained();
            $table->decimal('qty', 14, 3);
            $table->string('uom', 5);
            $table->decimal('price', 18, 2);
            $table->decimal('net_value', 18, 2);
            $table->decimal('confirmed_qty', 14, 3)->default(0);
            $table->decimal('requirement_qty', 14, 3)->default(0)->comment('kekurangan yang diteruskan ke PP (I1)');
            $table->decimal('delivered_qty', 14, 3)->default(0);
            $table->decimal('billed_qty', 14, 3)->default(0);
            $table->timestamps();
        });

        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->string('number', 12)->unique();
            $table->foreignId('sales_order_id')->constrained();
            $table->string('shipping_point', 4)->default('1000');
            $table->date('delivery_date');
            $table->string('status', 15)->default('CREATED')->comment('CREATED, PGI, BILLED');
            $table->unsignedBigInteger('gi_material_document_id')->nullable();
            $table->timestamp('pgi_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        Schema::create('delivery_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delivery_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('item_no');
            $table->foreignId('sales_order_item_id')->constrained();
            $table->foreignId('material_id')->constrained();
            $table->decimal('qty', 14, 3);
            $table->string('uom', 5);
            $table->string('storage_location', 4);
            $table->string('lot_number', 20)->nullable();
            $table->timestamps();
        });

        Schema::create('billings', function (Blueprint $table) {
            $table->id();
            $table->string('number', 12)->unique();
            $table->string('billing_type', 4)->default('F2');
            $table->foreignId('delivery_id')->constrained();
            $table->foreignId('sales_order_id')->constrained();
            $table->foreignId('customer_id')->constrained();
            $table->date('billing_date');
            $table->decimal('net_amount', 18, 2);
            $table->decimal('tax_amount', 18, 2);
            $table->decimal('gross_amount', 18, 2);
            $table->unsignedBigInteger('fi_document_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        Schema::create('billing_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('billing_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('item_no');
            $table->foreignId('delivery_item_id')->constrained();
            $table->foreignId('material_id')->constrained();
            $table->decimal('qty', 14, 3);
            $table->decimal('price', 18, 2);
            $table->decimal('net_value', 18, 2);
            $table->string('profit_center', 10)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['billing_items', 'billings', 'delivery_items', 'deliveries', 'sales_order_items', 'sales_orders'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
