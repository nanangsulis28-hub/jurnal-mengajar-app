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
        // HAPUS TABEL LAMA KALAU ADA (BIAR GAK ERROR "ALREADY EXISTS")
        Schema::dropIfExists('activity_logs'); 

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            
            // TIPE DATA AMAN (Tanpa Constraint Ketat)
            $table->unsignedBigInteger('user_id'); 
            $table->index('user_id'); // Biar cepat, tapi gak error FK

            $table->string('activity'); 
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};