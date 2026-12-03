<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Наименование модели
            $table->string('category')->nullable(); // Категория
            $table->string('subcategory')->nullable(); // Подкатегория
            $table->string('manufacturer')->nullable(); // Производство
            $table->string('image')->nullable(); // Путь к изображению
            $table->text('composition')->nullable(); // Состав
            $table->text('description')->nullable(); // Описание
            $table->decimal('price', 10, 2); // Цена
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};