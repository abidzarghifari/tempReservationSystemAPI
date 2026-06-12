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

        /**Reservation:
         *  
         * reservation data: ====
         * 
         * 'guest_id'
         * 'room_id'
         * 'reservation_date'
         * 'checkin_date'
         * 'checkout_date'
         * 'special_request'
         * 'total_payment'
         * 
         * payment data: ====
         * 
         * saved first:
         * 'invoice_code' 
         * 'status'
         * 'snap_token'
         * 
         * update later: 
         * 'expired_at'
         * 'payment_url'
         * 'payment_channel'
         * 'paid_at'
        */

        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            // Foreign Keys
            $table->foreignId('guest_id')->constrained('guests')->onDelete('cascade');
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            
            // Tanggal-tanggal
            $table->date('reservation_date');
            $table->date('checkin_date'); 
            $table->date('checkout_date');
            $table->string('special_request')->nullable();

            $table->bigInteger('total_payment');
            $table->integer('payment_methode')->nullable(); // tidak dipakai, ganti payment channel
            $table->boolean('payment_status')->default(false); // tidak dipakai, ganti status
            
            //payment gateway purpose
            $table->string('invoice_code')->unique()->nullable();
            $table->enum('status', ['PENDING', 'PAID', 'EXPIRED', 'CANCELED'])->default('PENDING');
            $table->dateTime('expired_at')->nullable();
            

            //update data setelah pembayaran ===========================================================
            // Data Payment Gateway
            $table->string('snap_token')->nullable();
            $table->string('payment_url')->nullable();
            $table->string('payment_channel')->nullable();
            $table->timestamp('paid_at')->nullable();


            //check status checkin user
            $table->boolean('is_checked_in')->default(false);
            $table->boolean('is_completed')->default(false);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
