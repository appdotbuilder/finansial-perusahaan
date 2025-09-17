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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique()->comment('Unique transaction reference');
            $table->date('transaction_date')->comment('Transaction date');
            $table->string('description')->comment('Transaction description');
            $table->decimal('amount', 15, 2)->comment('Transaction amount');
            $table->enum('type', ['income', 'expense', 'transfer'])->comment('Transaction type');
            $table->foreignId('debit_account_id')->constrained('accounts');
            $table->foreignId('credit_account_id')->constrained('accounts');
            $table->foreignId('created_by')->constrained('users');
            $table->text('notes')->nullable()->comment('Additional notes');
            $table->json('attachments')->nullable()->comment('File attachments');
            $table->timestamps();
            
            $table->index('transaction_date');
            $table->index('type');
            $table->index('created_by');
            $table->index(['type', 'transaction_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};