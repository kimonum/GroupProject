<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('groups', function (Blueprint $table) {
            $table->id(); // Первичный ключ
            $table->string('name', 50)->unique(); // Строка до 50 символов, уникальная
            $table->unsignedSmallInteger('course'); // Беззнаковое маленькое целое
            $table->string('specialty'); // Специальность
            $table->timestamps(); // created_at и updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('groups');
    }
};