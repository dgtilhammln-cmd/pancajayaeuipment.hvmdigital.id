<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            [
                'name'      => 'Auto2000 Astra',
                'alt_text'  => 'Logo Auto2000 Astra - Klien Dealer Resmi Panca Jaya Equipment',
                'city'      => 'Surabaya',
                'industry'  => 'Dealer Resmi ATPM',
                'order'     => 1,
                'is_active' => true,
            ],
            [
                'name'      => 'Honda Surabaya Center',
                'alt_text'  => 'Logo Honda Surabaya Center - Klien Dealer Resmi Panca Jaya Equipment',
                'city'      => 'Surabaya',
                'industry'  => 'Dealer Resmi ATPM',
                'order'     => 2,
                'is_active' => true,
            ],
            [
                'name'      => 'Bengkel BOS',
                'alt_text'  => 'Logo Bengkel BOS - Mitra Bengkel Umum Panca Jaya Equipment',
                'city'      => 'Jakarta',
                'industry'  => 'Bengkel Umum Modern',
                'order'     => 3,
                'is_active' => true,
            ],
            [
                'name'      => 'Nawilis Auto Service',
                'alt_text'  => 'Logo Nawilis Auto Service - Mitra Bengkel Spooring Panca Jaya Equipment',
                'city'      => 'Jakarta',
                'industry'  => 'Bengkel Spooring & Ban',
                'order'     => 4,
                'is_active' => true,
            ],
            [
                'name'      => 'Shop & Drive Astra',
                'alt_text'  => 'Logo Shop & Drive Astra - Mitra Bengkel Cepat Panca Jaya Equipment',
                'city'      => 'Indonesia',
                'industry'  => 'Fast Service Outlet',
                'order'     => 5,
                'is_active' => true,
            ],
            [
                'name'      => 'Mitsubishi Sun Star Motor',
                'alt_text'  => 'Logo Mitsubishi Sun Star Motor - Klien Dealer Resmi Panca Jaya Equipment',
                'city'      => 'Surabaya',
                'industry'  => 'Dealer Resmi ATPM',
                'order'     => 6,
                'is_active' => true,
            ],
            [
                'name'      => 'SMK Otomotif & BLK Indonesia',
                'alt_text'  => 'Logo SMK Otomotif & BLK - Mitra Pendidikan Vokasi Panca Jaya Equipment',
                'city'      => 'Jawa Timur',
                'industry'  => 'Institusi Pendidikan',
                'order'     => 7,
                'is_active' => true,
            ],
            [
                'name'      => 'PO & Armada Logistik Nasional',
                'alt_text'  => 'Logo Armada Bus & Truk Nasional - Klien Heavy Duty Panca Jaya Equipment',
                'city'      => 'Indonesia',
                'industry'  => 'Armada Bus & Truk',
                'order'     => 8,
                'is_active' => true,
            ],
        ];

        foreach ($clients as $c) {
            Client::updateOrCreate(
                ['name' => $c['name']],
                [
                    'alt_text'  => $c['alt_text'],
                    'city'      => $c['city'],
                    'industry'  => $c['industry'],
                    'order'     => $c['order'],
                    'is_active' => $c['is_active'],
                ]
            );
        }
    }
}
