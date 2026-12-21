<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public static function clientData(): array
    {
        return [
            ['name' => 'Toyota',                    'slug' => 'toyota',                    'city' => 'Nasional', 'industry' => 'Dealer Resmi ATPM'],
            ['name' => 'Mitsubishi Motors',         'slug' => 'mitsubishi-motors',         'city' => 'Nasional', 'industry' => 'Dealer Resmi ATPM'],
            ['name' => 'Chery',                     'slug' => 'chery',                     'city' => 'Nasional', 'industry' => 'Dealer Resmi ATPM'],
            ['name' => 'Dinas Pendidikan',          'slug' => 'dinas-pendidikan',          'city' => 'Nasional', 'industry' => 'Institusi Pendidikan'],
            ['name' => 'Kementerian Pendidikan',    'slug' => 'kementerian-pendidikan',    'city' => 'Nasional', 'industry' => 'Institusi Pemerintah'],
            ['name' => 'Kementerian Perhubungan',   'slug' => 'kementerian-perhubungan',   'city' => 'Nasional', 'industry' => 'Institusi Pemerintah'],
            ['name' => 'Kixx',                      'slug' => 'kixx',                      'city' => 'Nasional', 'industry' => 'Oli & Pelumas'],
            ['name' => 'BM1',                       'slug' => 'bm1',                       'city' => 'Nasional', 'industry' => 'Oli & Pelumas'],
            ['name' => 'GBT Lubricants',            'slug' => 'gbt-lubricants',            'city' => 'Nasional', 'industry' => 'Oli & Pelumas'],
            ['name' => 'Suzuki',                    'slug' => 'suzuki',                    'city' => 'Nasional', 'industry' => 'Dealer Resmi ATPM'],
            ['name' => 'Daihatsu',                  'slug' => 'daihatsu',                  'city' => 'Nasional', 'industry' => 'Dealer Resmi ATPM'],
            ['name' => 'Jaecoo',                    'slug' => 'jaecoo',                    'city' => 'Nasional', 'industry' => 'Dealer Resmi ATPM'],
            ['name' => 'CV Gapura Surya',           'slug' => 'cv-gapura-surya',           'city' => 'Indonesia', 'industry' => 'Mitra Industri'],
            ['name' => 'PT Era Kaltim Plantations', 'slug' => 'pt-era-kaltim-plantations', 'city' => 'Kalimantan Timur', 'industry' => 'Perkebunan & Armada'],
            ['name' => 'Universitas Kristen Petra', 'slug' => 'universitas-kristen-petra', 'city' => 'Surabaya', 'industry' => 'Universitas'],
            ['name' => 'DBM Motorsport',            'slug' => 'dbm-motorsport',            'city' => 'Surabaya', 'industry' => 'Bengkel & Motorsport'],
            ['name' => 'Honda AHASS',               'slug' => 'honda-ahass',               'city' => 'Nasional', 'industry' => 'Bengkel Resmi Motor'],
            ['name' => 'B-Quik',                    'slug' => 'b-quik',                    'city' => 'Nasional', 'industry' => 'Bengkel Umum Modern'],
        ];
    }

    public function run(): void
    {
        Client::query()->delete();

        foreach (self::clientData() as $idx => $c) {
            Client::create([
                'name'      => $c['name'],
                'logo'      => 'clients/' . $c['slug'] . '.png',
                'alt_text'  => 'Logo ' . $c['name'] . ' - Klien Panca Jaya Equipment',
                'city'      => $c['city'],
                'industry'  => $c['industry'],
                'order'     => $idx + 1,
                'is_active' => true,
            ]);
        }
    }
}
