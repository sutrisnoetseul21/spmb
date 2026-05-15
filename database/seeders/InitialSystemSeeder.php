<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\SchoolInfo;
use Illuminate\Database\Seeder;

class InitialSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Academic Year
        AcademicYear::updateOrCreate(
            ['id' => 1],
            [
                'nama' => '2026/2027',
                'tahun_mulai' => 2026,
                'tahun_selesai' => 2027,
                'is_aktif' => true,
            ]
        );

        // 2. Seed School Info
        SchoolInfo::updateOrCreate(
            ['id' => 1],
            [
                'nama_sekolah' => 'HAFLAITSOLUTION',
                'npsn' => '082227799114',
                'alamat' => 'Alamat Sekolah HAFLAITSOLUTION',
                'kepala_sekolah' => 'Nama Kepala Sekolah',
                'daya_tampung' => 100,
            ]
        );
    }
}
