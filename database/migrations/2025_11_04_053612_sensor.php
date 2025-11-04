<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi (untuk membuat tabel).
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('sensor', function (Blueprint $table) {
            
            // Kolom Dasar dan ID
            $table->id(); // id (Primary key, auto-increment)
            $table->uuid('uuid')->unique(); // uuid (Unique Identifier Universal, harus unik)
            
            // Kolom Data Sensor
            $table->string('tipe'); // tipe (Misalnya: TMP2346, TMP3542)
            $table->text('deskripsi')->nullable(); // deskripsi (Menggunakan text untuk deskripsi panjang, diizinkan null)
            
            // Kolom Geospasial
            $table->decimal('latitude', 10, 7); // latitude (Tipe decimal untuk koordinat, 10 digit total, 7 di belakang koma)
            $table->decimal('longitude', 10, 7); // longitude (Tipe decimal untuk koordinat, 10 digit total, 7 di belakang koma)
            $table->string('alamat'); // alamat
            
            // Kolom Nilai
            $table->integer('nilai'); // nilai (Rentang 30-100)
            
            // Kolom Waktu
            $table->date('tanggal'); // tanggal
            $table->time('jam'); // jam
            
            // Kolom Status
            $table->boolean('is_alarm')->default(false); // is_alarm (Boolean, default-nya false/tidak alarm)

            // Kolom Timestamp
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Balikkan (Reverse) migrasi (untuk menghapus tabel).
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('sensor');
    }
};