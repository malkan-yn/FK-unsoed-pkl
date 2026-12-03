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
            $table->string('booking_code', 40)->unique();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('room_id')->constrained('rooms');
            $table->date('booking_date')->index();
            $table->string('activity_name');
            $table->unsignedInteger('participant_count');
            $table->text('purpose');
            $table->text('notes')->nullable();
            $table->string('status', 30)->default('pending')->index();
            $table->text('rejection_reason')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['room_id', 'booking_date', 'status'], 'idx_bookings_room_date_status');
            $table->index(['user_id', 'status'], 'idx_bookings_user_status');
        });

        Schema::create('booking_time_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('time_slot_id')->constrained('time_slots');
            $table->timestamps();

            $table->unique(['booking_id', 'time_slot_id'], 'uq_booking_time_slot');
        });

        Schema::create('room_slot_reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->date('booking_date');
            $table->foreignId('time_slot_id')->constrained('time_slots')->cascadeOnDelete();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['room_id', 'booking_date', 'time_slot_id'], 'uq_room_date_slot_reservation');
            $table->index(['booking_id'], 'idx_reservations_booking');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_slot_reservations');
        Schema::dropIfExists('booking_time_slots');
        Schema::dropIfExists('bookings');
    }
};
