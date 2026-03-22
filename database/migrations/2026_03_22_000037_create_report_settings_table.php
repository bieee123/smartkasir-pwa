<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Create report_settings table for customizable report templates.
     * Allows businesses to customize their report appearance.
     */
    public function up(): void
    {
        Schema::create('report_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->cascadeOnDelete()
                ->index();
            $table->string('report_title')->default('Laporan Penjualan');
            $table->string('company_name')->nullable();
            $table->text('footer_note')->nullable();
            $table->timestamps();
            
            // Index for faster lookups by business
            $table->index('business_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_settings');
    }
};
