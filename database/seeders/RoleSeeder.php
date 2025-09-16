<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat role jika belum ada
        foreach (['admin', 'pemilik', 'penyewa'] as $r) {
            Role::firstOrCreate(['name' => $r, 'guard_name' => 'web']);
        }

        // Buat / update akun admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'], // cek unik email
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'), // ganti password aman
            ]
        );

        // Pastikan punya role admin
        if (!$admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }
    }
}
