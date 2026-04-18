<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('model_has_roles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('role_id');
            $table->unsignedBigInteger('model_id');
            $table->string('model_type'); // Menyimpan tipe model (misalnya User, Admin, dll.)
            $table->timestamps();

            // Menambahkan foreign key constraints jika diperlukan
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');

            // Menambahkan indeks untuk meningkatkan performa
            $table->index(['role_id', 'model_id', 'model_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('model_has_roles');
    }
};
