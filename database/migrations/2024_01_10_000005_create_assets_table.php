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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Asset name');
            $table->string('asset_code')->unique()->comment('Unique asset code');
            $table->enum('category', ['equipment', 'furniture', 'vehicle', 'building', 'computer', 'software', 'other'])->comment('Asset category');
            $table->decimal('purchase_price', 15, 2)->comment('Original purchase price');
            $table->date('purchase_date')->comment('Date of purchase');
            $table->integer('useful_life_years')->comment('Useful life in years');
            $table->enum('depreciation_method', ['straight_line', 'declining_balance'])->default('straight_line')->comment('Depreciation method');
            $table->decimal('accumulated_depreciation', 15, 2)->default(0)->comment('Total depreciation to date');
            $table->decimal('current_value', 15, 2)->comment('Current book value');
            $table->text('description')->nullable()->comment('Asset description');
            $table->string('location')->nullable()->comment('Asset location');
            $table->enum('status', ['active', 'disposed', 'sold'])->default('active')->comment('Asset status');
            $table->date('disposal_date')->nullable()->comment('Date of disposal');
            $table->decimal('disposal_value', 15, 2)->nullable()->comment('Disposal value');
            $table->timestamps();
            
            $table->index('category');
            $table->index('status');
            $table->index('purchase_date');
            $table->index(['status', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};