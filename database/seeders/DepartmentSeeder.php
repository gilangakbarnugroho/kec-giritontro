<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Seed the seven administrative units served by Kecamatan Giritontro.
     * Uses updateOrCreate so rerunning the seeder does not duplicate units.
     */
    public function run(): void
    {
        $units = [
            ['name' => 'Kelurahan Giritontro', 'code' => 'KEL-GIRITONTRO', 'description' => 'Wilayah layanan Kelurahan Giritontro'],
            ['name' => 'Kelurahan Bayemharjo', 'code' => 'KEL-BAYEMHARJO', 'description' => 'Wilayah layanan Kelurahan Bayemharjo'],
            ['name' => 'Desa Jatirejo', 'code' => 'DES-JATIREJO', 'description' => 'Wilayah layanan Desa Jatirejo'],
            ['name' => 'Desa Pucanganom', 'code' => 'DES-PUCANGANOM', 'description' => 'Wilayah layanan Desa Pucanganom'],
            ['name' => 'Desa Ngargoharjo', 'code' => 'DES-NGARGOHARJO', 'description' => 'Wilayah layanan Desa Ngargoharjo'],
            ['name' => 'Desa Tlogoharjo', 'code' => 'DES-TLOGOHARJO', 'description' => 'Wilayah layanan Desa Tlogoharjo'],
            ['name' => 'Desa Tlogosari', 'code' => 'DES-TLOGOSARI', 'description' => 'Wilayah layanan Desa Tlogosari'],
        ];

        foreach ($units as $unit) {
            Department::updateOrCreate(
                ['code' => $unit['code']],
                [
                    'name' => $unit['name'],
                    'description' => $unit['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
