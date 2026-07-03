<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$tables = [
    'pendaftaran',
    'mahasiswa',
    'profil_mahasiswa',
    'periode',
    'posisi',
    'posisi_periode',
    'seleksi',
    'pengumuman',
    'faq',
    'divisi',
    'pengguna',
    'personal_access_tokens'
];

echo "Mengaktifkan mode nonaktifkan FOREIGN KEY checks...\n";
DB::statement('SET FOREIGN_KEY_CHECKS = 0;');

foreach ($tables as $table) {
    if (Schema::hasTable($table)) {
        echo "Mengosongkan tabel: {$table}...\n";
        DB::table($table)->truncate();
    }
}

echo "Mengaktifkan kembali FOREIGN KEY checks...\n";
DB::statement('SET FOREIGN_KEY_CHECKS = 1;');

echo "Menjalankan seeder AdminSeeder...\n";
$seeder = new \Database\Seeders\AdminSeeder();
$seeder->run();

echo "Database berhasil dibersihkan dan akun admin telah didaftarkan ulang!\n";
