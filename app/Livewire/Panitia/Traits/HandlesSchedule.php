<?php
namespace App\Livewire\Panitia\Traits;

use App\Models\PpdbSchedule;
use App\Models\AcademicYear;

trait HandlesSchedule
{
    public $scheduleId;
    public $tgl_pendaftaran_1, $tgl_pendaftaran_2, $tgl_pendaftaran_3, $tgl_pendaftaran_4;
    public $tgl_ukur_jarak_1, $tgl_ukur_jarak_2;
    public $tgl_analisis_mulai, $tgl_analisis_selesai;
    public $tgl_pengumuman;
    public $tgl_daftar_ulang_1, $tgl_daftar_ulang_2;
    public $tgl_awal_tahun;
    public $is_aktif_jadwal, $keterangan_jadwal;

    public function saveSchedule()
    {
        $activeYear = AcademicYear::where('is_aktif', true)->first();
        if (!$activeYear) return;

        PpdbSchedule::updateOrCreate(
            ['academic_year_id' => $activeYear->id, 'school_info_id' => null],
            [
                'tgl_pendaftaran_1' => $this->tgl_pendaftaran_1,
                'tgl_pendaftaran_2' => $this->tgl_pendaftaran_2,
                'tgl_pendaftaran_3' => $this->tgl_pendaftaran_3,
                'tgl_pendaftaran_4' => $this->tgl_pendaftaran_4,
                'tgl_ukur_jarak_1' => $this->tgl_ukur_jarak_1,
                'tgl_ukur_jarak_2' => $this->tgl_ukur_jarak_2,
                'tgl_analisis_mulai' => $this->tgl_analisis_mulai,
                'tgl_analisis_selesai' => $this->tgl_analisis_selesai,
                'tgl_pengumuman' => $this->tgl_pengumuman,
                'tgl_daftar_ulang_1' => $this->tgl_daftar_ulang_1,
                'tgl_daftar_ulang_2' => $this->tgl_daftar_ulang_2,
                'tgl_awal_tahun' => $this->tgl_awal_tahun,
                'is_aktif' => $this->is_aktif_jadwal,
                'keterangan' => $this->keterangan_jadwal,
            ]
        );

        session()->flash('success', 'Jadwal SPMB berhasil diperbarui.');
    }
}
