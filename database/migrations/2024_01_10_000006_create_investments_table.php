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
        Schema::create('investments', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Investment name');
            $table->enum('type', ['stocks', 'bonds', 'mutual_funds', 'real_estate', 'crypto', 'commodities', 'other'])->comment('Investment type');
            $table->string('symbol')->nullable()->comment('Ticker symbol or identifier');
            $table->integer('quantity')->comment('Number of shares/units');
            $table->decimal('purchase_price', 15, 4)->comment('Price per unit at purchase');
            $table->decimal('current_price', 15, 4)->comment('Current price per unit');
            $table->date('purchase_date')->comment('Date of purchase');
            $table->decimal('total_invested', 15, 2)->comment('Total amount invested');
            $table->decimal('current_value', 15, 2)->comment('Current total value');
            $table->decimal('unrealized_gain_loss', 15, 2)->comment('Unrealized gain or loss');
            $table->decimal('realized_gain_loss', 15, 2)->default(0)->comment('Realized gain or loss');
            $table->text('notes')->nullable()->comment('Investment notes');
            $table->foreignId('managed_by')->constrained('users');
            $table->timestamps();
            
            $table->index('type');
            $table->index('purchase_date');
            $table->index('managed_by');
            $table->index(['type', 'purchase_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investments');
    }
};