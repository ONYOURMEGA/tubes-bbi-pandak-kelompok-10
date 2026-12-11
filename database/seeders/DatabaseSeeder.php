<?php

namespace Database\Seeders;

use App\Models\{User, JenisIkan, Kolam, SeleksiInduk, Pemijahan, Pemeliharaan, Panen};
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
{
    $admin = User::create(['nama_lengkap' => 'Administrator', 'username' => 'admin', 'password' => 'admin12345', 'role' => 'admin']);
    User::create(['nama_lengkap' => 'Petugas Produksi', 'username' => 'petugas', 'password' => 'petugas12345', 'role' => 'petugas']);

    foreach (['Nila', 'Lele', 'Mas', 'Gurame', 'Patin'] as $n) {
        JenisIkan::create(['nama_ikan' => $n]);
    }
    foreach (['Kolam 1', 'Kolam 2', 'Kolam 3'] as $n) {
        Kolam::create(['nama_kolam' => $n, 'jenis_kolam' => 'Tanah']);
    }

    // data contoh 6 bulan terakhir (hapus sebelum dipakai sungguhan)
    foreach (range(0, 5) as $b) {
        $dasar = ['tanggal_kegiatan' => now()->subMonths($b)->toDateString(), 'jenis_ikan_id' => 1, 'created_by' => $admin->id];
        SeleksiInduk::create($dasar + ['jumlah_induk' => 10 + $b, 'kondisi_induk' => 'Baik']);
        Pemijahan::create($dasar + ['jumlah' => 6, 'hasil' => $b % 2 ? 'Berhasil' : 'Tidak Berhasil']);
        Pemeliharaan::create($dasar + ['kolam_id' => 1, 'jumlah' => 5000, 'kondisi' => 'Baik']);
        Panen::create($dasar + ['kolam_id' => 1, 'jumlah' => 4000 - 100 * $b]);
    }
}
}
