<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus akun admin lama dari proyek sebelumnya
        DB::table('users')
            ->whereIn('email', ['superadmin@jasamaintenancetrafo.com', 'admin@jasamaintenancetrafo.com'])
            ->delete();

        DB::table('users')->updateOrInsert(
            ['email' => 'superadmin@pancajayaequipment.com'],
            [
                'name'              => 'Super Admin PJE',
                'email'             => 'superadmin@pancajayaequipment.com',
                'password'          => Hash::make('PjeSuperAdmin2026!'),
                'role'              => 'superadmin',
                'permissions'       => null,
                'is_active'         => true,
                'email_verified_at' => now(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]
        );

        DB::table('users')->updateOrInsert(
            ['email' => 'admin@pancajayaequipment.com'],
            [
                'name'              => 'Admin Konten PJE',
                'email'             => 'admin@pancajayaequipment.com',
                'password'          => Hash::make('PjeAdmin2026!'),
                'role'              => 'admin',
                'permissions'       => json_encode([
                    'dashboard', 'analytics', 'services', 'service_categories',
                    'gallery', 'articles', 'testimonials', 'clients',
                    'leads', 'wa', 'page_management',
                ]),
                'is_active'         => true,
                'email_verified_at' => now(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]
        );

        $this->command->info('✅ Akun Admin PJE berhasil dibuat!');
        $this->command->info('   Super Admin : superadmin@pancajayaequipment.com / PjeSuperAdmin2026!');
        $this->command->info('   Admin       : admin@pancajayaequipment.com / PjeAdmin2026!');
        $this->command->info('   Login       : https://pancajayaequipment.hvmdigital.id/admin/login');
    }
}
