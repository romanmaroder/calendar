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
        Schema::create('client_availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->tinyInteger('day_of_week'); // 1=Пн ... 7=Вс
            $table->tinyInteger('booking_lead_weeks')->default(2);
            $table->time('start_time');
            $table->time('end_time')->nullable(); // интервал, если нужен
            $table->timestamps();

            $table->index(['client_id', 'day_of_week']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_availabilities');
    }
};
