<?php

namespace Database\Seeders;

use App\Models\Child;
use Illuminate\Database\Seeder;

class ChildSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['3507011001240001', 'Budi Santoso',   '2024-01-10', 'L', 3.20, 'Jl. Mawar No. 1',    'Siti Aminah'],
            ['3507014511230002', 'Citra Lestari',  '2023-11-05', 'P', 2.90, 'Jl. Melati No. 5',   'Rina Wati'],
            ['3507011803240003', 'Dimas Pratama',  '2024-03-18', 'L', 3.50, 'Jl. Kenanga No. 7',  'Dewi Sartika'],
            ['3507016208230004', 'Eka Putri',      '2023-08-22', 'P', 3.10, 'Jl. Anggrek No. 3',  'Lestari'],
            ['3507010205240005', 'Fajar Ramadhan', '2024-05-02', 'L', 3.00, 'Jl. Dahlia No. 9',   'Nur Hasanah'],
            ['3507015412230006', 'Gita Maharani',  '2023-12-14', 'P', 2.80, 'Jl. Cempaka No. 2',  'Yuni Astuti'],
            ['3507012702240007', 'Hadi Wijaya',    '2024-02-27', 'L', 3.40, 'Jl. Flamboyan 11',   'Sri Wahyuni'],
            ['3507017009230008', 'Intan Permata',  '2023-09-30', 'P', 3.30, 'Jl. Teratai No. 4',  'Maya Sari'],
            ['3507010804240009', 'Joko Susilo',    '2024-04-08', 'L', 3.60, 'Jl. Seruni No. 6',   'Ani Rahayu'],
            ['3507015910230010', 'Kirana Dewi',    '2023-10-19', 'P', 2.95, 'Jl. Bougenvil 8',    'Fitri Handayani'],
            ['3507011506240011', 'Lutfi Hakim',    '2024-06-15', 'L', 3.15, 'Jl. Kamboja No. 10', 'Endang Susanti'],
            ['3507014307230012', 'Mawar Indah',    '2023-07-03', 'P', 3.05, 'Jl. Sakura No. 12',  'Tutik Hartini'],
        ];

        foreach ($data as [$nik, $name, $birth, $gender, $weight, $address, $mother]) {
            Child::create([
                'nik'          => $nik,
                'name'         => $name,
                'birth_date'   => $birth,
                'gender'       => $gender,
                'birth_weight' => $weight,
                'address'      => $address,
                'mother_name'  => $mother,
            ]);
        }
    }
}