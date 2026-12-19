<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'superadmin@jasamaintenancetrafo.com'],
            [
                'name'              => 'Super Admin',
                'email'             => 'superadmin@jasamaintenancetrafo.com',
                'password'          => Hash::make('Jasamaintenancetrafo123!'),
                'role'              => 'superadmin',
                'permissions'       => null,
                'is_active'         => true,
                'email_verified_at' => now(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]
        );

        DB::table('users')->updateOrInsert(
            ['email' => 'admin@jasamaintenancetrafo.com'],
            [
                'name'              => 'Super Admin',
                'email'             => 'admin@jasamaintenancetrafo.com',
                'password'          => Hash::make('Jasamaintenancetrafo123!'),
                'role'              => 'superadmin',
                'permissions'       => null,
                'is_active'         => true,
                'email_verified_at' => now(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]
        );

        $this->command->info('✅ Super Admin user berhasil dibuat!');
        $this->command->info('   Email    : superadmin@jasamaintenancetrafo.com (atau admin@jasamaintenancetrafo.com)');
        $this->command->info('   Password : Jasamaintenancetrafo123!');
        $this->command->info('   Login    : https://pancajayaequipment.hvmdigital.id/admin/login');
    }
}
