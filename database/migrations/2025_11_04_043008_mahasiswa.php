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
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id(); // Membuat kolom 'id' sebagai primary key dan auto-increment
            $table->string('nama');
            $table->string('email')->unique(); // Kolom 'email' harus unik
            $table->string('jurusan');
            $table->string('umur');
            $table->timestamps(); // Membuat kolom 'created_at' dan 'updated_at'
        });
    }

    /**
     * @return 
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};
