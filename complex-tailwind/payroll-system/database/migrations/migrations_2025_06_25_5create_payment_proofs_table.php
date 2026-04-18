<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_proofs', function (Blueprint $table) {
            $table->id()->comment('Primary key');
            $table->unsignedBigInteger('payroll_request_id')->comment('Foreign key to payroll_requests');
            $table->foreign('payroll_request_id')->references('id')->on('payroll_requests')->onDelete('cascade');
            $table->string('file_path')->comment('Path to stored payment proof file');
            $table->string('file_hash')->comment('SHA-256 hash of file for integrity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_proofs');
    }
};
