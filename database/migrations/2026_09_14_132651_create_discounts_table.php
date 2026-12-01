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
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();

            // Название скидки — показывается в админке и клиенту
            $table->string('name');

            // Тип скидки: percent — процент от стоимости, fixed — фиксированная сумма
            $table->enum('type', ['percent', 'fixed'])->default('percent');

            // Значение: для percent — сколько процентов (например, 10 = 10%),
            // для fixed — сколько валюты отнять (например, 500 = 500 рублей)
            $table->decimal('value', 10, 2)->default(0);

            // К какой сущности применяется. Все три nullable —
            // если все null, скидка глобальная (на всё).
            // Можно комбинировать: например, service_id + user_id = скидка
            // только у конкретного мастера на конкретную услугу.
            $table->foreignId('service_id')->nullable()->constrained('services')->onDelete('cascade');
            $table->foreignId('group_id')->nullable()->constrained('service_groups')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');

            // Период действия скидки
            $table->dateTime('starts_at')->nullable();   // если null — действует с момента создания
            $table->dateTime('ends_at')->nullable();     // если null — бессрочно

            // Минимальная цена услуги, при которой скидка начинает работать.
            // Например, скидка действует только на услуги дороже 1000 ₽
            $table->decimal('min_price', 10, 2)->nullable();

            // Максимальная сумма скидки — ограничитель для процентных скидок.
            // Например: 20% скидка, но не более 1500 ₽
            $table->decimal('max_discount_amount', 10, 2)->nullable();

            // Можно ли суммировать эту скидку с другими
            $table->boolean('is_stackable')->default(false);

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Индексы для быстрого поиска активных скидок
            $table->index(['is_active', 'starts_at', 'ends_at']);
            $table->index(['service_id', 'is_active']);
            $table->index(['group_id', 'is_active']);
            $table->index(['user_id', 'is_active']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};
