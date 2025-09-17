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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique()->comment('Unique invoice number');
            $table->string('client_name')->comment('Client or customer name');
            $table->string('client_email')->nullable()->comment('Client email address');
            $table->text('client_address')->nullable()->comment('Client address');
            $table->date('issue_date')->comment('Invoice issue date');
            $table->date('due_date')->comment('Payment due date');
            $table->decimal('subtotal', 15, 2)->comment('Subtotal amount');
            $table->decimal('tax_rate', 5, 2)->default(0)->comment('Tax rate percentage');
            $table->decimal('tax_amount', 15, 2)->default(0)->comment('Tax amount');
            $table->decimal('total_amount', 15, 2)->comment('Total invoice amount');
            $table->decimal('paid_amount', 15, 2)->default(0)->comment('Amount paid');
            $table->enum('status', ['draft', 'sent', 'paid', 'overdue', 'cancelled'])->default('draft')->comment('Invoice status');
            $table->text('notes')->nullable()->comment('Additional notes');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->index('status');
            $table->index('due_date');
            $table->index('created_by');
            $table->index(['status', 'due_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};