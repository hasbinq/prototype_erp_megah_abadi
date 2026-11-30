<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Financial Accounting & Controlling, plus tabel document flow lintas modul.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fi_documents', function (Blueprint $table) {
            $table->id();
            $table->string('number', 12);
            $table->unsignedSmallInteger('fiscal_year');
            $table->string('company_code', 4)->default('1000');
            $table->string('doc_type', 2)->comment('WE GR, WA GI, RE invoice, KR vendor, KZ bayar vendor, RV billing, DZ terima bayar');
            $table->date('posting_date');
            $table->string('reference')->nullable();
            $table->string('header_text')->nullable();
            $table->string('source_type', 20)->nullable();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->decimal('total', 18, 2)->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->unique(['number', 'fiscal_year']);
        });

        Schema::create('fi_document_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fi_document_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('line_no');
            $table->string('gl_account', 10);
            $table->char('dc', 1)->comment('D = debit, C = kredit');
            $table->decimal('amount', 18, 2);
            $table->foreignId('vendor_id')->nullable()->constrained();
            $table->foreignId('customer_id')->nullable()->constrained();
            $table->foreignId('material_id')->nullable()->constrained();
            $table->string('cost_center', 10)->nullable();
            $table->string('profit_center', 10)->nullable();
            $table->unsignedBigInteger('production_order_id')->nullable();
            $table->string('text')->nullable();
            $table->boolean('is_open_item')->default(false);
            $table->date('due_date')->nullable();
            $table->unsignedBigInteger('clearing_document_id')->nullable();
            $table->date('cleared_at')->nullable();
            $table->foreign('gl_account')->references('number')->on('gl_accounts');
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10)->comment('VENDOR (F-53) atau CUSTOMER (F-28)');
            $table->foreignId('vendor_id')->nullable()->constrained();
            $table->foreignId('customer_id')->nullable()->constrained();
            $table->decimal('amount', 18, 2);
            $table->string('bank_account', 10)->default('113100');
            $table->date('posting_date');
            $table->foreignId('fi_document_id')->constrained();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        Schema::create('co_documents', function (Blueprint $table) {
            $table->id();
            $table->string('number', 12)->unique();
            $table->date('posting_date');
            $table->string('business_transaction', 10)->comment('COIN = dari FI, RKL = alokasi aktivitas, GR = output order');
            $table->foreignId('fi_document_id')->nullable()->constrained();
            $table->string('text')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        Schema::create('co_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('co_document_id')->constrained()->cascadeOnDelete();
            $table->string('cost_element', 10);
            $table->string('cost_center', 10)->nullable();
            $table->foreignId('production_order_id')->nullable()->constrained();
            $table->string('profit_center', 10)->nullable();
            $table->decimal('amount', 18, 2)->comment('positif = debit, negatif = kredit');
            $table->string('text')->nullable();
            $table->timestamps();
        });

        Schema::create('document_links', function (Blueprint $table) {
            $table->id();
            $table->string('source_type', 20);
            $table->unsignedBigInteger('source_id');
            $table->string('target_type', 20);
            $table->unsignedBigInteger('target_id');
            $table->string('note')->nullable();
            $table->timestamps();
            $table->index(['source_type', 'source_id']);
            $table->index(['target_type', 'target_id']);
        });
    }

    public function down(): void
    {
        foreach (['document_links', 'co_lines', 'co_documents', 'payments', 'fi_document_lines', 'fi_documents'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
