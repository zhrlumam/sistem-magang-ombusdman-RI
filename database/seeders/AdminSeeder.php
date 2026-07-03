<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin already exists
        if (!Pengguna::where('email', 'admin@ombudsman.go.id')->exists()) {
            Pengguna::create([
                'nama' => 'Administrator SIPMOJATIM',
                'email' => 'admin@ombudsman.go.id',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'status_aktif' => true,
            ]);
        }

        // Optional: Super Admin
        if (!Pengguna::where('email', 'superadmin@ombudsman.go.id')->exists()) {
            Pengguna::create([
                'nama' => 'Super Admin',
                'email' => 'superadmin@ombudsman.go.id',
                'password' => Hash::make('superadmin123'),
                'role' => 'super_admin',
                'status_aktif' => true,
            ]);
        }
    }
}
