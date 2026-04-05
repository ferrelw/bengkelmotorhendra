<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->nullable();
            $table->string('telp', 20)->nullable();
            $table->string('motor')->nullable();
            $table->string('layanan')->nullable();
            $table->text('keluhan')->nullable();
            $table->enum('status', ['baru', 'dikonfirmasi', 'selesai', 'dibatalkan'])->default('baru');
            $table->dateTime('tanggal_booking')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
