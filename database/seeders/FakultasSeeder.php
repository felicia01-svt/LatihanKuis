<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FakultasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fakultas = [
            [
                'nama_fakultas' =>'Fakultas Teknik',
                'nama_dekan' => 'Dr. Rich',

            ],
            [
                'nama_fakultas' =>'Fakultas Ekonomi dan Bisnis',
                'nama_dekan' => 'Prof Siti',

            ],
            [
                'nama_fakultas' =>'Fakultas Kesehatan',
                'nama_dekan' => 'Dr. Joshua',

            ],
            [
                'nama_fakultas' =>'Fakultas Humaniora',
                'nama_dekan' => 'Dr. Jennie',

            ],
            [
                'nama_fakultas' => 'Fakultas Sejarah',
                'nama_dekan' => 'Prof Horange',
            ],
      
        ];
        foreach ($fakultas as $data) {
            Fakultas::create($data);
        }
    }
}
