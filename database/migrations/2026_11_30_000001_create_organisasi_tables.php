<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Struktur organisasi, setting, penomoran dokumen, dan favorites user.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_codes', function (Blueprint $table) {
            $table->string('code', 4)->primary();
            $table->string('name');
            $table->string('currency', 3)->default('IDR');
            $table->string('controlling_area', 4);
            $table->timestamps();
        });

        Schema::create('plants', function (Blueprint $table) {
            $table->string('code', 4)->primary();
            $table->string('name');
            $table->string('company_code', 4);
            $table->foreign('company_code')->references('code')->on('company_codes');
            $table->timestamps();
        });

        Schema::create('storage_locations', function (Blueprint $table) {
            $table->string('code', 4)->primary();
            $table->string('name');
            $table->string('plant_code', 4);
            $table->string('material_type', 2)->comment('RM, SC, FG');
            $table->foreign('plant_code')->references('code')->on('plants');
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 50)->primary();
            $table->string('value');
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('number_ranges', function (Blueprint $table) {
            $table->string('object', 20)->primary();
            $table->string('description');
            $table->string('prefix', 10)->default('');
            $table->unsignedBigInteger('current_number');
            $table->unsignedTinyInteger('pad_length')->default(0);
            $table->timestamps();
        });

        Schema::create('user_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('tcode', 20);
            $table->timestamps();
            $table->unique(['user_id', 'tcode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_favorites');
        Schema::dropIfExists('number_ranges');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('storage_locations');
        Schema::dropIfExists('plants');
        Schema::dropIfExists('company_codes');
    }
};
