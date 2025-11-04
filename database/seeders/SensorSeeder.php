<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Illuminate\Support\Str; // Diperlukan untuk Str::uuid()

class SensorSeeder extends Seeder
{
    /**
     * Jalankan penanaman (seeding) basis data.
     *
     * @return void
     */
    public function run(): void
    {
        // Inisialisasi Faker dengan lokal Indonesia (id_ID)
        $faker = Faker::create('id_ID');

        // Daftar tipe sensor yang diperbolehkan sesuai ketentuan
        $tipe_sensor = ['TMP2346', 'TMP3542', 'TMP2233', 'TMP2235'];

        // Looping untuk membuat 100 data sensor
        $jumlah_data = 100;
        for ($i = 0; $i < $jumlah_data; $i++) {
            
            // Tentukan apakah alarm aktif (misalnya, 20% kemungkinan)
            $alarm_aktif = $faker->boolean(20); 

            DB::table('sensor')->insert([
                // Kolom UUID
                'uuid' => Str::uuid(), 
                
                // Kolom Tipe Sensor
                'tipe' => $faker->randomElement($tipe_sensor),
                
                // Kolom Deskripsi
                'deskripsi' => $faker->sentence(6),
                
                // Kolom Lokasi: Latitude & Longitude (misalnya, sekitar Indonesia)
                'latitude' => $faker->latitude(-11.0, 6.0), 
                'longitude' => $faker->longitude(95.0, 141.0),
                
                // Kolom Alamat
                'alamat' => $faker->address,
                
                // Kolom Nilai: Rentang 30-100
                'nilai' => $faker->numberBetween(30, 100),
                
                // Kolom Tanggal dan Jam
                'tanggal' => $faker->date(),
                'jam' => $faker->time(),
                
                // Kolom Status Alarm
                'is_alarm' => $alarm_aktif,
                
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}