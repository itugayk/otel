<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();        // VB-XXXXXX
            $table->foreignId('room_type_id')->constrained()->cascadeOnDelete();

            $table->string('guest_name');
            $table->string('guest_email')->nullable();
            $table->string('guest_phone');

            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedSmallInteger('nights');
            $table->unsignedSmallInteger('adults')->default(2);
            $table->unsignedSmallInteger('children')->default(0);

            $table->decimal('price_per_night', 10, 2);    // kayıt anındaki fiyat
            $table->decimal('total_price', 10, 2);

            $table->string('status')->default('pending'); // App\Enums\ReservationStatus
            $table->string('source')->default('online');  // online | admin
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['room_type_id', 'check_in', 'check_out']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
