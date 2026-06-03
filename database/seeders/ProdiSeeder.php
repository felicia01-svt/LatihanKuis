<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use App\Models\Prodi;
use Illuminate\Database\Seeder;

class ProdiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $prodi = [
            [
                
                'nama_prodi' => 'Teknik Informatika',
                'nama_kaprodi' => 'Dr. Rich',
                'alias_prodi' => 'TI',
                
            ],
            [
                
                'nama_prodi' => 'Sistem Informasi',
                'nama_kaprodi' => 'Prof. Siti',
                'alias_prodi' => 'SI',
                
            ],
            [
                
                'nama_prodi' => 'Manajemen',
                'nama_kaprodi' => 'Dr. Joshua',
                'alias_prodi' => 'MNJ',
                
            ],
            [
              
                'nama_prodi' => 'Keperawatan',
                'nama_kaprodi' => 'Dr. Jennie',
                'alias_prodi' => 'KPR',
              
            ],
            [
             
                'nama_prodi' => 'Sastra Inggris',
                'nama_kaprodi' => 'Prof. Horange',
                'alias_prodi' => 'SI',
               
            ],
        ];
        
        foreach ($prodi as $prodi) {
            $prodi['fakultas_id'] = Fakultas::inRandomOrder()->first()->id;
            
            Prodi::create($prodi);
        }
    }
}
