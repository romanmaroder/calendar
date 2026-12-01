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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained('service_groups')->onDelete('cascade');
            $table->string('name');                     // «Маникюр классический»
            $table->decimal('price', 10, 2);           // базовая цена
            $table->integer('sort_order')->default(0);  // сортировка внутри группы
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // индексы для быстрой сортировки и фильтрации
            $table->index(['group_id', 'sort_order']);
            $table->index(['name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
