<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id()->comment('Primary key');
            $table->string('name')->comment('Employee full name');
            $table->string('email')->unique()->comment('Employee email');
            $table->string('nik')->unique()->comment('National ID number, encrypted');
            $table->text('base_salary')->comment('Base salary, encrypted');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
