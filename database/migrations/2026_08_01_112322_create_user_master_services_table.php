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
        Schema::create('user_master_services', function (Blueprint $table) {
            $table->id();
            // user_id — это мастер из стандартной таблицы users
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');

            // base | fixed | percent | amount
            $table->enum('price_type', ['base', 'fixed', 'percent', 'amount'])->default('base');

            // фиксированная цена ИЛИ процент
            $table->decimal('price_value', 10, 2)->default(0);

            $table->unique(['user_id', 'service_id']);
            $table->timestamps();

            $table->index(['user_id', 'service_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_master_services');
    }
};
