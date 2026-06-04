<?php

namespace App\Livewire\Concerns\Verification;

use App\Models\SchoolOfOrigin;
use App\Models\DistanceMeasurement;

trait HasFormHelpers
{
    // =========================================================
    // Form Population
    // =========================================================

    protected function populateForms(): void
    {
        $s = $this->student;

        // Step 1
        $this->regForm->no_pendaftaran = $s->no_pendaftaran;
        $this->regForm->tanggal_mendaftar = $s->tanggal_mendaftar?->format('Y-m-d');
        $this->regForm->admission_path_id = $s->admission_path_id;
        $this->regForm->school_of_origin_id = $s->school_of_origin_id;
        $this->regForm->searchOriginSchool = $s->schoolOfOrigin?->nama ?? '';
        $this->regForm->status_seleksi = $s->status_seleksi;
        $this->distance_measurement_id = $s->distance_measurement_id;
        if ($s->distance_measurement_id) {
            $this->selected_measurement = $s->distanceMeasurement;
            $this->has_measured_distance = true;
        }

        // Step 2
        $this->personalForm->nama_lengkap = $s->nama_lengkap;
        $this->personalForm->nisn = $s->nisn;
        $this->personalForm->nik = $s->nik;
        $this->personalForm->no_kk = $s->no_kk;
        $this->personalForm->no_reg_akta = $s->no_reg_akta;
        $this->personalForm->jenis_kelamin = $s->jenis_kelamin ?? 'L';
        $this->personalForm->tempat_lahir = $s->tempat_lahir;
        $this->personalForm->tanggal_lahir = $s->tanggal_lahir?->format('Y-m-d');
        $this->personalForm->agama = $s->agama ?? 'Islam';
        $this->personalForm->jumlah_saudara_kandung = $s->jumlah_saudara_kandung ?? 0;
        $this->personalForm->anak_ke = $s->anak_ke ?? 1;
        $this->personalForm->no_hp = $s->no_hp;
        $this->personalForm->email = $s->email;

        // Step 3
        $this->addressForm->alamat_jalan = $s->alamat_jalan;
        $this->addressForm->dusun = $s->dusun;
        $this->addressForm->rt = $s->rt;
        $this->addressForm->rw = $s->rw;
        $this->addressForm->desa_kelurahan = $s->desa_kelurahan;
        $this->addressForm->kecamatan = $s->kecamatan;
        $this->addressForm->kabupaten_kota = $s->kabupaten_kota;
        $this->addressForm->provinsi = $s->provinsi;
        $this->addressForm->kodepos = $s->kodepos;
        $this->addressForm->tempat_tinggal = $s->tempat_tinggal ?? '01) Bersama orang tua';
        $this->addressForm->mode_transportasi = $s->mode_transportasi ?? 'Bersepeda';

        // Step 4
        $parent = $s->parent;
        if ($parent) {
            $this->parentForm->nama_ayah = $parent->nama_ayah;
            $this->parentForm->nik_ayah = $parent->nik_ayah;
            $this->parentForm->tahun_lahir_ayah = $parent->tahun_lahir_ayah;
            $this->parentForm->pendidikan_ayah = $parent->pendidikan_ayah;
            $this->parentForm->pekerjaan_ayah = $parent->pekerjaan_ayah;
            $this->parentForm->penghasilan_ayah = $parent->penghasilan_ayah;
            $this->parentForm->nama_ibu = $parent->nama_ibu;
            $this->parentForm->nik_ibu = $parent->nik_ibu;
            $this->parentForm->tahun_lahir_ibu = $parent->tahun_lahir_ibu;
            $this->parentForm->pendidikan_ibu = $parent->pendidikan_ibu;
            $this->parentForm->pekerjaan_ibu = $parent->pekerjaan_ibu;
            $this->parentForm->penghasilan_ibu = $parent->penghasilan_ibu;
            $this->parentForm->nama_wali = $parent->nama_wali;
            $this->parentForm->nik_wali = $parent->nik_wali;
            $this->parentForm->tahun_lahir_wali = $parent->tahun_lahir_wali;
            $this->parentForm->pendidikan_wali = $parent->pendidikan_wali;
            $this->parentForm->pekerjaan_wali = $parent->pekerjaan_wali;
            $this->parentForm->penghasilan_wali = $parent->penghasilan_wali;
        }

        // Step 5
        $this->periodicForm->tinggi_badan = $s->tinggi_badan;
        $this->periodicForm->berat_badan = $s->berat_badan;
        $this->periodicForm->lingkar_kepala = $s->lingkar_kepala;
        $this->periodicForm->jarak_sekolah_meter = $s->jarak_sekolah_meter;
        $this->periodicForm->waktu_tempuh_menit = $s->waktu_tempuh_menit;

        // Step 6
        $grade = $s->grade;
        if ($grade) {
            $this->academicForm->grade_data = [
                'rata_rata_rapor' => $grade->rata_rata_rapor ?? 0,
                'nilai_tka'       => $grade->nilai_tka ?? 0,
                'nilai_tka_mtk'   => $grade->nilai_tka_mtk ?? 0,
                'nilai_tka_bindo' => $grade->nilai_tka_bindo ?? 0,
                'skor_prestasi'   => $grade->skor_prestasi ?? 0,
                'skor_akhir'      => $grade->skor_akhir ?? 0,
            ];
        } else {
            $this->academicForm->grade_data = [
                'rata_rata_rapor' => 0, 'nilai_tka' => 0,
                'nilai_tka_mtk'   => 0, 'nilai_tka_bindo' => 0,
                'skor_prestasi'   => 0, 'skor_akhir' => 0,
            ];
        }
        $this->academicForm->achievements_data = $s->achievements->map(fn($a) => [
            'nama_lomba'  => $a->nama_lomba,
            'tingkat'     => $a->tingkat,
            'tahun'       => $a->tahun,
            'peringkat'   => $a->peringkat,
            'jenis'       => $a->jenis ?? 'Perorangan',
            'skor'        => $a->skor,
            'file_piagam' => null,
        ])->toArray();

        // Step 7
        $this->docForm->punya_kip = $s->punya_kip ?? false;
        $this->docForm->nomor_kip = $s->nomor_kip;
        $this->docForm->penerima_kip = $s->penerima_kip ?? false;
        $this->docForm->alasan_menolak_pip = $s->alasan_menolak_pip;
        $welfares = $s->welfares ?? collect();
        $this->docForm->welfares_data = $welfares->map(fn($w) => [
            'jenis' => $w->jenis, 'nomor_kartu' => $w->nomor_kartu, 'nama_di_kartu' => $w->nama_di_kartu,
        ])->toArray();

        $docs = $s->documents->whereNotIn('jenis_dokumen', [
            'Rapor', 'Hasil TKA', 'Bukti Jarak (Surat Domisili/KK)',
        ])->filter(fn($d) => !str_starts_with($d->jenis_dokumen, 'Piagam'))->values();
        $required = ['KK', 'Akta', 'Ijazah', 'Pas Foto'];
        $docList = [];
        foreach ($required as $r) {
            $docList[] = ['jenis_dokumen' => $r, 'file_path' => $docs->firstWhere('jenis_dokumen', $r)?->file_path];
        }
        foreach ($docs as $d) {
            if (!in_array($d->jenis_dokumen, $required)) {
                $docList[] = ['jenis_dokumen' => $d->jenis_dokumen, 'file_path' => $d->file_path];
            }
        }
        $docList = array_map(function ($item) use ($s) {
            $rec = $s->documents->firstWhere('jenis_dokumen', $item['jenis_dokumen']);
            $item['doc_id'] = $rec?->id;
            return $item;
        }, $docList);

        $this->docForm->documents_data = $docList;
        $this->uploadedFiles = array_fill(0, count($docList), null);
        $this->captureInitialStepData();
    }

    // =========================================================
    // Livewire Lifecycle
    // =========================================================

    public function updated($property): void
    {
        if (str_contains($property, 'academicForm')) {
            if (preg_match('/academicForm\.achievements_data\.(\d+)\.(tingkat|peringkat|jenis)/', $property, $matches)) {
                $this->updateAchievementSkor((int)$matches[1]);
            }
            $this->academicForm->calculateTotalScore($this->bobotRapot, $this->bobotTka);
        }
    }

    public function updateAchievementSkor(int $index): void
    {
        $ach = $this->academicForm->achievements_data[$index] ?? null;
        if ($ach) {
            $tingkat  = $ach['tingkat'] ?? '';
            $peringkat = $ach['peringkat'] ?? '';
            $jenis    = $ach['jenis'] ?? 'Perorangan';

            if ($tingkat && $peringkat && isset($this->skor_prestasi[$tingkat][$peringkat][$jenis])) {
                $this->academicForm->achievements_data[$index]['skor'] = $this->skor_prestasi[$tingkat][$peringkat][$jenis];
            } else {
                $this->academicForm->achievements_data[$index]['skor'] = 0;
            }
        }
    }

    // =========================================================
    // Quick Helpers (dipanggil dari Blade via wire:click)
    // =========================================================

    public function addAchievement(): void
    {
        $this->academicForm->achievements_data[] = [
            'nama_lomba' => '', 'tingkat' => '', 'tahun' => date('Y'),
            'peringkat' => '', 'jenis' => 'Perorangan', 'skor' => 0, 'file_piagam' => null,
        ];
    }

    public function removeAchievement(int $i): void
    {
        unset($this->academicForm->achievements_data[$i]);
        $this->academicForm->achievements_data = array_values($this->academicForm->achievements_data);
        $this->academicForm->calculateTotalScore();
    }

    public function toggleKip(bool $s): void
    {
        $this->docForm->punya_kip = $s;
    }

    public function addWelfare(): void
    {
        $this->docForm->welfares_data[] = ['jenis' => '01) PKH', 'nomor_kartu' => '', 'nama_di_kartu' => ''];
    }

    public function removeWelfare(int $i): void
    {
        unset($this->docForm->welfares_data[$i]);
        $this->docForm->welfares_data = array_values($this->docForm->welfares_data);
    }

    public function addLainnya(): void
    {
        $this->docForm->documents_data[] = ['jenis_dokumen' => 'Lainnya', 'file_path' => null];
        $this->uploadedFiles[] = null;
    }

    public function removeDocument(int $i): void
    {
        unset($this->docForm->documents_data[$i]);
        $this->docForm->documents_data = array_values($this->docForm->documents_data);
        unset($this->uploadedFiles[$i]);
        $this->uploadedFiles = array_values($this->uploadedFiles);
    }

    public function copyParentToWali(string $t): void
    {
        $this->parentForm->copyToWali($t);
    }

    public function selectSchool(int $id, string $nama): void
    {
        $this->regForm->school_of_origin_id = $id;
        $this->regForm->searchOriginSchool = $nama;
    }

    public function clearSchool(): void
    {
        $this->regForm->school_of_origin_id = null;
        $this->regForm->searchOriginSchool = '';
    }

    public function selectUkurJarakStudent(int $id): void
    {
        $m = DistanceMeasurement::find($id);
        if ($m) {
            $this->distance_measurement_id = $id;
            $this->selected_measurement = $m;
            $this->periodicForm->jarak_sekolah_meter = $m->jarak_meter;
            $this->regForm->school_of_origin_id = $m->school_of_origin_id;
            $this->regForm->searchOriginSchool = $m->schoolOfOrigin?->nama ?? '';
        }
    }

    public function clearUkurJarakSelection(): void
    {
        $this->distance_measurement_id = null;
        $this->selected_measurement = null;
    }

    public function removeFile(string $field, ?int $index = null): void
    {
        if ($field === 'berkas_rapor') {
            $this->berkas_rapor = null;
        } elseif ($field === 'berkas_tka') {
            $this->berkas_tka = null;
        } elseif ($field === 'temp_bukti_jarak') {
            $this->temp_bukti_jarak = null;
        } elseif ($field === 'file_piagam' && $index !== null) {
            $this->academicForm->achievements_data[$index]['file_piagam'] = null;
        } elseif ($field === 'uploadedFiles' && $index !== null) {
            $this->uploadedFiles[$index] = null;
        }
    }

    public function saveQuickSchool(): void
    {
        $this->validate([
            'new_school_nama' => 'required|min:3',
            'new_school_npsn' => 'nullable|numeric|digits:8',
        ]);
        $sc = SchoolOfOrigin::create([
            'nama'             => $this->new_school_nama,
            'npsn'             => $this->new_school_npsn,
            'school_info_id'   => $this->school_info_id,
            'academic_year_id' => $this->academic_year_id,
        ]);
        $this->regForm->school_of_origin_id = $sc->id;
        $this->regForm->searchOriginSchool = $sc->nama;
        $this->showQuickSchoolModal = false;
        $this->reset(['new_school_nama', 'new_school_npsn']);
        $this->allSchoolsOfOrigin = SchoolOfOrigin::orderBy('nama')->select('id', 'nama', 'npsn')->get()->toArray();
    }
}
