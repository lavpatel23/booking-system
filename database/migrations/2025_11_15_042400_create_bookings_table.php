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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name', 150);
            $table->string('customer_email', 150)->index();
            $table->date('booking_date')->index();
            $table->enum('booking_type', ['full_day', 'half_day', 'custom'])->index();
            $table->enum('booking_slot', ['first_half', 'second_half'])->nullable()->index();
            $table->time('start_time')->nullable()->index();
            $table->time('end_time')->nullable()->index();
            $table->timestamps();

            $table->index(['booking_date', 'start_time', 'end_time'], 'idx_date_start_end');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
