<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Production Planning: planned order, production order, komponen (reservasi), konfirmasi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planned_orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 12)->unique();
            $table->foreignId('material_id')->constrained();
            $table->decimal('qty', 14, 3);
            $table->string('uom', 5);
            $table->date('start_date');
            $table->date('finish_date');
            $table->foreignId('sales_order_item_id')->nullable()->constrained();
            $table->unsignedBigInteger('parent_production_order_id')->nullable();
            $table->string('status', 12)->default('OPEN')->comment('OPEN, CONVERTED');
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        Schema::create('production_orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 12)->unique();
            $table->string('order_type', 4)->default('PP01');
            $table->foreignId('material_id')->constrained();
            $table->decimal('qty', 14, 3);
            $table->string('uom', 5);
            $table->date('start_date');
            $table->date('finish_date');
            $table->foreignId('planned_order_id')->nullable()->constrained();
            $table->foreignId('sales_order_item_id')->nullable()->constrained();
            $table->unsignedBigInteger('parent_production_order_id')->nullable();
            $table->string('cost_center', 10)->default('CC-PROD');
            $table->string('status', 10)->default('CRTD')->comment('CRTD, REL, CNF, TECO');
            $table->decimal('confirmed_qty', 14, 3)->default(0);
            $table->decimal('material_cost', 18, 2)->default(0);
            $table->decimal('activity_cost', 18, 2)->default(0);
            $table->string('lot_number', 20)->nullable();
            $table->timestamp('released_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        Schema::create('production_order_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_order_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('item_no');
            $table->foreignId('material_id')->constrained();
            $table->decimal('required_qty', 14, 3);
            $table->decimal('withdrawn_qty', 14, 3)->default(0);
            $table->string('uom', 5);
            $table->string('storage_location', 4);
            $table->string('formula')->nullable();
            $table->timestamps();
        });

        Schema::create('confirmations', function (Blueprint $table) {
            $table->id();
            $table->string('number', 12)->unique();
            $table->foreignId('production_order_id')->constrained();
            $table->decimal('yield_qty', 14, 3);
            $table->boolean('final')->default(true);
            $table->boolean('qc_purity_ok')->default(false);
            $table->boolean('qc_weight_ok')->default(false);
            $table->boolean('qc_visual_ok')->default(false);
            $table->decimal('qc_avg_weight', 10, 3)->nullable();
            $table->string('qc_note')->nullable();
            $table->unsignedBigInteger('gi_material_document_id')->nullable();
            $table->unsignedBigInteger('gr_material_document_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['confirmations', 'production_order_components', 'production_orders', 'planned_orders'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
