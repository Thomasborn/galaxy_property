<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_requests', function (Blueprint $table) {
            $table->id()->comment('Primary key');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade')->comment('Employee for payroll');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade')->comment('Finance user who created request');
            $table->decimal('salary', 15, 2)->comment('Base salary amount');
            $table->decimal('bonus', 15, 2)->default(0)->comment('Bonus amount');
            $table->decimal('pph_tax', 15, 2)->comment('PPh21 tax amount');
            $table->decimal('net_salary', 15, 2)->comment('Net salary after deductions');
            $table->enum('status', ['pending', 'approved', 'rejected', 'paid'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null')->comment('Manager who approved/rejected');
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('paid_by')->nullable()->constrained('users')->onDelete('set null')->comment('Finance who processed payment');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_requests');
    }
};
