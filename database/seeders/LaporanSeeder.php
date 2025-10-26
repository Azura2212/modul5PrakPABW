<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class LaporanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('laporan')->insert([
            'nama_pelapor' => 'Andre Aqul Syafiq',
            'jenis_bencana' => 'Banjir',
            'deskripsi' => 'Banjir melanda kawasan pusat kota akibat curah hujan tinggi.',
            'lokasi' => 'Manado, Sulawesi Utara',
            'foto' => 'banjir1.jpg',
            'created_at' => now(),
            'updated_at' => now(),
            ]);
    }
}
