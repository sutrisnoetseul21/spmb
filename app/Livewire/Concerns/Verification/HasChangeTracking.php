<?php

namespace App\Livewire\Concerns\Verification;

trait HasChangeTracking
{
    // =========================================================
    // Capture & Compare Step Data (untuk deteksi perubahan)
    // =========================================================

    public function captureInitialStepData(): void
    {
        $this->initialStepData = $this->getStepData($this->currentStep);
    }

    public function getStepData(int $step): array
    {
        switch ($step) {
            case 1:
                $data = [
                    'no_pendaftaran'      => $this->regForm->no_pendaftaran,
                    'tanggal_mendaftar'   => $this->regForm->tanggal_mendaftar,
                    'school_of_origin_id' => $this->regForm->school_of_origin_id,
                    'searchOriginSchool'  => $this->regForm->searchOriginSchool,
                ];
                if ($this->selectedDasarSeleksi === 'nilai') {
                    $data['rata_rata_rapor'] = $this->academicForm->grade_data['rata_rata_rapor'] ?? 0;
                    $data['nilai_tka_mtk']   = $this->academicForm->grade_data['nilai_tka_mtk'] ?? 0;
                    $data['nilai_tka_bindo'] = $this->academicForm->grade_data['nilai_tka_bindo'] ?? 0;
                }
                // Strip file_piagam (TemporaryUploadedFile) sebelum encode
                // agar tidak terjadi false-positive saat compare
                $data['achievements'] = json_encode(array_map(function ($ach) {
                    $clean = $ach;
                    unset($clean['file_piagam']);
                    return $clean;
                }, $this->academicForm->achievements_data));
                return $data;
            case 2:
                return $this->personalForm->all();
            case 3:
                return $this->addressForm->all();
            case 4:
                return $this->parentForm->all();
            case 5:
                return $this->periodicForm->all();
            case 6:
                return [
                    'rata_rata_rapor' => $this->academicForm->grade_data['rata_rata_rapor'] ?? 0,
                    'nilai_tka_mtk'   => $this->academicForm->grade_data['nilai_tka_mtk'] ?? 0,
                    'nilai_tka_bindo' => $this->academicForm->grade_data['nilai_tka_bindo'] ?? 0,
                    'achievements'    => json_encode(array_map(function ($ach) {
                        $clean = $ach;
                        unset($clean['file_piagam']);
                        return $clean;
                    }, $this->academicForm->achievements_data)),
                ];
            case 7:
                return [
                    'punya_kip'          => $this->docForm->punya_kip,
                    'nomor_kip'          => $this->docForm->nomor_kip,
                    'penerima_kip'       => $this->docForm->penerima_kip,
                    'alasan_menolak_pip' => $this->docForm->alasan_menolak_pip,
                ];
            default:
                return [];
        }
    }

    public function compareStepData(array $old, array $new): array
    {
        $diff = [];
        foreach ($old as $key => $oldVal) {
            $newVal = $new[$key] ?? null;

            if ($key === 'achievements') {
                $oldAch = json_decode($oldVal, true) ?? [];
                $newAch = json_decode($newVal, true) ?? [];
                if ($oldAch !== $newAch) {
                    $diff[] = [
                        'key'       => 'achievements',
                        'label'     => 'Data Prestasi',
                        'old_value' => $this->formatAchievementsForLog($oldAch),
                        'new_value' => $this->formatAchievementsForLog($newAch),
                    ];
                }
                continue;
            }

            if ((string)$oldVal !== (string)$newVal) {
                $diff[] = [
                    'key'       => $key,
                    'label'     => $this->getFieldLabel($key),
                    'old_value' => $this->formatFieldValue($key, $oldVal),
                    'new_value' => $this->formatFieldValue($key, $newVal),
                ];
            }
        }
        return $diff;
    }

    private function formatAchievementsForLog(array $achievements): string
    {
        if (empty($achievements)) return '(Kosong)';
        $items = [];
        foreach ($achievements as $ach) {
            $name      = $ach['nama_lomba'] ?: '-';
            $tingkat   = $ach['tingkat'] ?: '-';
            $jenis     = $ach['jenis'] ?: 'Perorangan';
            $peringkat = $ach['peringkat'] ?: '-';
            $tahun     = $ach['tahun'] ?: '-';
            $skor      = $ach['skor'] ?? 0;
            $items[]   = "$name ($tingkat, $jenis, $peringkat, $tahun, Skor: $skor)";
        }
        return implode('; ', $items);
    }

    public function getFieldLabel(string $key): string
    {
        $labels = [
            'no_pendaftaran'        => 'No. Pendaftaran',
            'tanggal_mendaftar'     => 'Tanggal Mendaftar',
            'school_of_origin_id'   => 'ID Sekolah Asal',
            'searchOriginSchool'    => 'Sekolah Asal',
            'nama_lengkap'          => 'Nama Lengkap',
            'nisn'                  => 'NISN',
            'nik'                   => 'NIK',
            'no_kk'                 => 'No. KK',
            'no_reg_akta'           => 'No. Registrasi Akta',
            'jenis_kelamin'         => 'Jenis Kelamin',
            'tempat_lahir'          => 'Tempat Lahir',
            'tanggal_lahir'         => 'Tanggal Lahir',
            'agama'                 => 'Agama',
            'jumlah_saudara_kandung'=> 'Jumlah Saudara Kandung',
            'anak_ke'               => 'Anak Ke',
            'no_hp'                 => 'No. HP',
            'email'                 => 'Email',
            'alamat_jalan'          => 'Alamat Jalan',
            'dusun'                 => 'Dusun',
            'rt'                    => 'RT',
            'rw'                    => 'RW',
            'desa_kelurahan'        => 'Desa/Kelurahan',
            'kecamatan'             => 'Kecamatan',
            'kabupaten_kota'        => 'Kabupaten/Kota',
            'provinsi'              => 'Provinsi',
            'kodepos'               => 'Kode Pos',
            'tempat_tinggal'        => 'Tempat Tinggal',
            'mode_transportasi'     => 'Mode Transportasi',
            'nama_ayah'             => 'Nama Ayah',
            'nik_ayah'              => 'NIK Ayah',
            'tahun_lahir_ayah'      => 'Tahun Lahir Ayah',
            'pendidikan_ayah'       => 'Pendidikan Ayah',
            'pekerjaan_ayah'        => 'Pekerjaan Ayah',
            'penghasilan_ayah'      => 'Penghasilan Ayah',
            'nama_ibu'              => 'Nama Ibu',
            'nik_ibu'               => 'NIK Ibu',
            'tahun_lahir_ibu'       => 'Tahun Lahir Ibu',
            'pendidikan_ibu'        => 'Pendidikan Ibu',
            'pekerjaan_ibu'         => 'Pekerjaan Ibu',
            'penghasilan_ibu'       => 'Penghasilan Ibu',
            'nama_wali'             => 'Nama Wali',
            'nik_wali'              => 'NIK Wali',
            'tahun_lahir_wali'      => 'Tahun Lahir Wali',
            'pendidikan_wali'       => 'Pendidikan Wali',
            'pekerjaan_wali'        => 'Pekerjaan Wali',
            'penghasilan_wali'      => 'Penghasilan Wali',
            'tinggi_badan'          => 'Tinggi Badan',
            'berat_badan'           => 'Berat Badan',
            'lingkar_kepala'        => 'Lingkar Kepala',
            'jarak_sekolah_meter'   => 'Jarak ke Sekolah (meter)',
            'waktu_tempuh_menit'    => 'Waktu Tempuh (menit)',
            'rata_rata_rapor'       => 'Rata-rata Rapor',
            'nilai_tka_mtk'         => 'Nilai TKA MTK',
            'nilai_tka_bindo'       => 'Nilai TKA B.Indo',
            'punya_kip'             => 'Punya KIP',
            'nomor_kip'             => 'Nomor KIP',
            'penerima_kip'          => 'Penerima KIP',
            'alasan_menolak_pip'    => 'Alasan Menolak PIP',
        ];
        return $labels[$key] ?? ucwords(str_replace('_', ' ', $key));
    }

    public function formatFieldValue(string $key, $value): string
    {
        if (is_bool($value)) return $value ? 'Ya' : 'Tidak';
        if (empty($value)) return '-';
        return (string)$value;
    }

    // =========================================================
    // DM Sync Helpers
    // =========================================================

    private function hasDmLink(): bool
    {
        return !empty($this->student->distance_measurement_id);
    }

    private function getDmSyncFields(int $step): array
    {
        $dm = $this->student->distanceMeasurement;
        if (!$dm) return [];

        $fields = [];
        if ($step === 1 && (int)$dm->school_of_origin_id !== (int)$this->regForm->school_of_origin_id) {
            $fields[] = [
                'label' => 'Sekolah Asal',
                'lama'  => $dm->schoolOfOrigin?->nama ?? '-',
                'baru'  => $this->regForm->searchOriginSchool ?? '-',
            ];
        }
        if ($step === 2) {
            if ($dm->nama_lengkap !== $this->personalForm->nama_lengkap)
                $fields[] = ['label' => 'Nama Lengkap', 'lama' => $dm->nama_lengkap, 'baru' => $this->personalForm->nama_lengkap];
            if ($dm->nik !== $this->personalForm->nik)
                $fields[] = ['label' => 'NIK', 'lama' => $dm->nik, 'baru' => '*** (disembunyikan)'];
            if ($dm->nisn !== $this->personalForm->nisn)
                $fields[] = ['label' => 'NISN', 'lama' => $dm->nisn, 'baru' => '*** (disembunyikan)'];
        }
        return $fields;
    }

    private function appendStudentEditLog(\App\Models\Student $s, int $step, array $changes): void
    {
        if (empty($changes)) return;
        $stepLabel = $step === 0 ? 'verifikasi' : 'step-' . $step;
        $logEntry = '[' . now()->format('d/m/Y H:i') . '] '
            . auth()->user()->name
            . ' (' . $stepLabel . '): '
            . implode('; ', $changes);
        $s->update(['edit_log' => trim(ltrim(($s->edit_log ?? '') . "\n" . $logEntry))]);
        $s->refresh();
    }
}
