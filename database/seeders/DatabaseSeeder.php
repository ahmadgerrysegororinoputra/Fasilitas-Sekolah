<?php

namespace Database\Seeders;

use App\Models\FacilityCategory;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Admin Sekolah',
                'email' => 'admin@sekolah.test',
                'role' => 'admin',
            ],
            [
                'name' => 'Bapak Guru',
                'email' => 'guru@sekolah.test',
                'role' => 'guru',
            ],
            [
                'name' => 'Teknisi Sekolah',
                'email' => 'teknisi@sekolah.test',
                'role' => 'teknisi',
            ],
            [
                'name' => 'Siswa Contoh',
                'email' => 'siswa@sekolah.test',
                'role' => 'siswa',
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('password'),
                    'role' => $account['role'],
                ]
            );
        }

        $locations = [
            ['name' => 'Lab PPLG 1', 'building' => 'Gedung B', 'floor' => 'Lantai 2', 'code' => 'LAB-PPLG-1'],
            ['name' => 'Lab PPLG 2', 'building' => 'Gedung B', 'floor' => 'Lantai 2', 'code' => 'LAB-PPLG-2'],
            ['name' => 'Kelas 10 RPL', 'building' => 'Gedung A', 'floor' => 'Lantai 1', 'code' => 'KLS-10-RPL'],
            ['name' => 'Perpustakaan', 'building' => 'Gedung Utama', 'floor' => 'Lantai 1', 'code' => 'PERPUS'],
            ['name' => 'Ruang Guru', 'building' => 'Gedung Utama', 'floor' => 'Lantai 1', 'code' => 'R-GURU'],
            ['name' => 'Toilet Siswa', 'building' => 'Gedung C', 'floor' => 'Lantai 1', 'code' => 'WC-SISWA'],
            ['name' => 'Lapangan Olahraga', 'building' => 'Area Luar', 'floor' => 'Dasar', 'code' => 'LAP-01'],
        ];

        foreach ($locations as $loc) {
            Location::updateOrCreate(['code' => $loc['code']], $loc);
        }

        $categories = [
            ['name' => 'Elektronik & Proyektor', 'description' => 'Proyektor, speaker, TV kelas, dan perangkat elektronik'],
            ['name' => 'AC & Pendingin', 'description' => 'Air conditioner, kipas angin, dan ventilasi'],
            ['name' => 'Mebel & Bangku', 'description' => 'Meja, kursi, lemari, dan papan tulis'],
            ['name' => 'Listrik & Lampu', 'description' => 'Stop kontak, saklar, lampu penerangan, dan kabel'],
            ['name' => 'Jaringan & Komputer', 'description' => 'PC lab, router Wi-Fi, kabel LAN'],
            ['name' => 'Sanitasi & Bangunan', 'description' => 'Keran air, toilet, pintu, jendela, dan atap'],
        ];

        foreach ($categories as $cat) {
            FacilityCategory::updateOrCreate(['name' => $cat['name']], $cat);
        }
    }
}
