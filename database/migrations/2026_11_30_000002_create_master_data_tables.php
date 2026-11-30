<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Master data: akun, cost center, profit center, material, BOM, vendor, customer.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gl_accounts', function (Blueprint $table) {
            $table->string('number', 10)->primary();
            $table->string('name');
            $table->string('type', 2)->comment('BS = neraca, PL = laba rugi');
            $table->string('cost_element', 10)->nullable()->comment('primer, sekunder, pendapatan');
            $table->timestamps();
        });

        Schema::create('profit_centers', function (Blueprint $table) {
            $table->string('code', 10)->primary();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('cost_centers', function (Blueprint $table) {
            $table->string('code', 10)->primary();
            $table->string('name');
            $table->string('category', 1)->comment('F produksi, H servis, V penjualan, W administrasi');
            $table->string('person_responsible')->nullable();
            $table->string('profit_center', 10)->nullable();
            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();
            $table->foreign('profit_center')->references('code')->on('profit_centers');
            $table->timestamps();
        });

        Schema::create('cost_center_plans', function (Blueprint $table) {
            $table->id();
            $table->string('cost_center', 10);
            $table->string('gl_account', 10);
            $table->unsignedSmallInteger('fiscal_year');
            $table->decimal('plan_amount', 18, 2);
            $table->foreign('cost_center')->references('code')->on('cost_centers');
            $table->foreign('gl_account')->references('number')->on('gl_accounts');
            $table->unique(['cost_center', 'gl_account', 'fiscal_year']);
            $table->timestamps();
        });

        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('name');
            $table->string('type', 2)->comment('RM = ROH, SC = HALB, FG = FERT');
            $table->string('base_uom', 5);
            $table->string('material_group', 20)->nullable();
            $table->decimal('gross_weight', 12, 3)->nullable()->comment('gram');
            $table->decimal('net_weight', 12, 3)->nullable()->comment('gram');
            $table->decimal('purity', 6, 4)->nullable()->comment('kadar, 0.75 = 18K');
            $table->string('storage_location', 4);
            $table->string('profit_center', 10)->nullable();
            // view Sales
            $table->decimal('sales_price', 18, 2)->nullable();
            // view Purchasing
            $table->string('purchasing_group', 3)->nullable();
            $table->string('procurement_type', 1)->default('F')->comment('F = beli, E = produksi sendiri');
            // view MRP 1-3
            $table->string('mrp_type', 2)->default('PD');
            $table->string('lot_size', 2)->default('EX');
            $table->unsignedSmallInteger('planned_delivery_days')->default(0);
            $table->unsignedSmallInteger('production_days')->default(0);
            $table->decimal('safety_stock', 12, 3)->default(0);
            // view Accounting
            $table->string('price_control', 1)->default('V');
            $table->decimal('moving_price', 18, 2)->default(0);
            $table->decimal('valuated_qty', 18, 3)->default(0);
            $table->decimal('valuated_value', 18, 2)->default(0);
            $table->string('stock_account', 10);
            $table->foreign('storage_location')->references('code')->on('storage_locations');
            $table->foreign('profit_center')->references('code')->on('profit_centers');
            $table->foreign('stock_account')->references('number')->on('gl_accounts');
            $table->timestamps();
        });

        Schema::create('material_uoms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->string('uom', 5);
            $table->decimal('to_base', 14, 6)->comment('1 uom alternatif = x uom dasar');
            $table->timestamps();
            $table->unique(['material_id', 'uom']);
        });

        Schema::create('activity_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained();
            $table->string('cost_center', 10);
            $table->decimal('rate', 18, 2)->comment('Rp per uom dasar output');
            $table->foreign('cost_center')->references('code')->on('cost_centers');
            $table->timestamps();
        });

        Schema::create('boms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->unique()->constrained();
            $table->decimal('base_qty', 12, 3)->default(1);
            $table->decimal('loss_percent', 5, 2)->default(0);
            $table->string('note')->nullable();
            $table->timestamps();
        });

        Schema::create('bom_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bom_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('item_no');
            $table->foreignId('component_id')->constrained('materials');
            $table->decimal('qty', 14, 3);
            $table->string('uom', 5);
            $table->boolean('is_metal')->default(false);
            $table->string('formula')->nullable();
            $table->timestamps();
        });

        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('name');
            $table->string('category');
            $table->string('city')->nullable();
            $table->unsignedSmallInteger('payment_terms_days')->default(30);
            $table->string('recon_account', 10)->default('160000');
            $table->timestamps();
        });

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('name');
            $table->string('dist_channel', 2);
            $table->string('city')->nullable();
            $table->unsignedSmallInteger('payment_terms_days')->default(30);
            $table->string('recon_account', 10)->default('140000');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['customers', 'vendors', 'bom_items', 'boms', 'activity_rates', 'material_uoms', 'materials',
            'cost_center_plans', 'cost_centers', 'profit_centers', 'gl_accounts'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
