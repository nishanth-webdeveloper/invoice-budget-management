<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('email')->nullable();
            $table->string('phone')->nullable(); $table->text('address')->nullable(); $table->timestamps();
        });
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('email')->nullable();
            $table->string('phone')->nullable(); $table->text('address')->nullable(); $table->timestamps();
        });
        Schema::create('products', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('type')->default('Product');
            $table->decimal('default_price', 12, 2)->default(0); $table->timestamps();
        });
        Schema::create('invoices', function (Blueprint $table) {
            $table->id(); $table->enum('type', ['purchase', 'sales']); $table->string('invoice_number')->unique();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->date('invoice_date'); $table->date('due_date');
            $table->decimal('subtotal', 12, 2); $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('tax_rate', 5, 2)->default(0); $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total', 12, 2); $table->enum('status', ['Paid', 'Pending', 'Overdue'])->default('Pending');
            $table->text('notes')->nullable(); $table->timestamps();
        });
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id(); $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->string('description'); $table->decimal('quantity', 12, 2);
            $table->decimal('unit_price', 12, 2); $table->decimal('amount', 12, 2); $table->timestamps();
        });
        Schema::create('budgets', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->enum('period_type', ['Monthly', 'Yearly']);
            $table->date('start_date'); $table->date('end_date'); $table->decimal('amount', 12, 2); $table->timestamps();
        });
        Schema::create('expenses', function (Blueprint $table) {
            $table->id(); $table->foreignId('budget_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title'); $table->string('category'); $table->date('expense_date');
            $table->decimal('amount', 12, 2); $table->text('notes')->nullable(); $table->timestamps();
        });
        Schema::create('payments', function (Blueprint $table) {
            $table->id(); $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->date('payment_date'); $table->decimal('amount', 12, 2);
            $table->string('method')->nullable(); $table->string('reference')->nullable(); $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments'); Schema::dropIfExists('expenses'); Schema::dropIfExists('budgets');
        Schema::dropIfExists('invoice_items'); Schema::dropIfExists('invoices'); Schema::dropIfExists('products');
        Schema::dropIfExists('suppliers'); Schema::dropIfExists('customers');
    }
};
