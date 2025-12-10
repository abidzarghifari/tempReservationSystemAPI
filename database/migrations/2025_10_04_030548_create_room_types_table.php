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
        Schema::create('room_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->bigInteger('price'); // Harga sewa kamar
            // Fasilitas (ditambahkan)
            $table->boolean('ac')->default(false);
            $table->boolean('tv')->default(false);
            $table->boolean('wifi')->default(false);
            $table->boolean('heater')->default(false);
            $table->boolean('free_breakfast')->default(false); // Fasilitas baru
            $table->boolean('free_laundry')->default(false); // Fasilitas baru
            $table->string('deskription');
            $table->string('media_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_types');
    }
};
