<?php

namespace App\Livewire\Concerns\Verification;

use App\Models\Student;
use App\Models\DistanceMeasurement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HasStepSaving
{
    protected function saveCurrentStep(): void
    {
        DB::transaction(function () {
            $s = $this->student;
            switch ($this->currentStep) {
                case 1:
                    $this->regForm->validate();

                    // Capture data lama untuk log sebelum update
                    $oldSchoolId   = $s->school_of_origin_id;
                    $oldSchoolName = $s->schoolOfOrigin?->nama ?? '-';

                    $s->update([
                        'no_pendaftaran'      => $this->regForm->no_pendaftaran,
                        'tanggal_mendaftar'   => $this->regForm->tanggal_mendaftar,
                        'school_of_origin_id' => $this->regForm->school_of_origin_id,
                    ]);

                    if ($this->selectedDasarSeleksi === 'nilai') {
                        $grade = $s->grade;
                        if (!$grade) {
                            $grade = $s->grade()->create();
                        }
                        $grade->update([
                            'rata_rata_rapor' => $this->academicForm->grade_data['rata_rata_rapor'] ?? 0,
                            'nilai_tka_mtk'   => $this->academicForm->grade_data['nilai_tka_mtk'] ?? 0,
                            'nilai_tka_bindo' => $this->academicForm->grade_data['nilai_tka_bindo'] ?? 0,
                        ]);
                        $this->academicForm->calculateTotalScore($this->bobotRapot, $this->bobotTka);
                        $grade->update([
                            'nilai_tka'     => $this->academicForm->grade_data['nilai_tka'] ?? 0,
                            'skor_prestasi' => $this->academicForm->grade_data['skor_prestasi'] ?? 0,
                            'skor_akhir'    => $this->academicForm->grade_data['skor_akhir'] ?? 0,
                        ]);
                    }

                    $this->saveAchievementsToDb($s);

                    // Log perubahan ke students.edit_log
                    $changes1 = [];
                    if ((int)$oldSchoolId !== (int)$this->regForm->school_of_origin_id)
                        $changes1[] = 'Sekolah Asal: ' . $oldSchoolName . ' → ' . ($this->regForm->searchOriginSchool ?? '-');
                    if (!empty($changes1)) $this->appendStudentEditLog($s, 1, $changes1);
                    elseif ($s->wasChanged()) $this->appendStudentEditLog($s, 1, ['Data pendaftaran diperbarui']);

                    // Sync ke distance_measurements jika ada DM link
                    if ($s->distance_measurement_id && (int)$oldSchoolId !== (int)$this->regForm->school_of_origin_id) {
                        $dm = DistanceMeasurement::find($s->distance_measurement_id);
                        if ($dm) {
                            $logDm = '[' . now()->format('d/m/Y H:i') . '] '
                                . auth()->user()->name
                                . ' (data-siswa): Sekolah Asal: ' . $oldSchoolName . ' → ' . ($this->regForm->searchOriginSchool ?? '-');
                            $dm->update([
                                'school_of_origin_id' => $this->regForm->school_of_origin_id,
                                'keterangan'          => trim(ltrim(($dm->keterangan ?? '') . "\n" . $logDm)),
                            ]);
                        }
                    }
                    break;

                case 2:
                    $this->validate([
                        'personalForm.nama_lengkap' => 'required|string|max:255',
                        'personalForm.nik' => ['required', 'numeric', 'digits:16',
                            function ($a, $v, $fail) {
                                $e = Student::where('nik', $v)
                                    ->where('id', '!=', $this->student->id)
                                    ->where('academic_year_id', $this->academic_year_id)
                                    ->first();
                                if ($e) $fail('NIK sudah terdaftar: ' . $e->no_pendaftaran);
                            }],
                        'personalForm.nisn' => ['required', 'numeric', 'digits:10',
                            function ($a, $v, $fail) {
                                $e = Student::where('nisn', $v)
                                    ->where('id', '!=', $this->student->id)
                                    ->where('academic_year_id', $this->academic_year_id)
                                    ->first();
                                if ($e) $fail('NISN sudah terdaftar: ' . $e->no_pendaftaran);
                            }],
                        'personalForm.jenis_kelamin' => 'required|in:L,P',
                        'personalForm.tanggal_lahir' => 'required|date',
                        'personalForm.no_hp'         => 'required|string',
                    ]);

                    $oldNama = $s->nama_lengkap;
                    $oldNik  = $s->nik;
                    $oldNisn = $s->nisn;

                    $s->update($this->personalForm->all());

                    $changes2 = [];
                    if ($oldNama !== $this->personalForm->nama_lengkap)
                        $changes2[] = 'Nama: ' . $oldNama . ' → ' . $this->personalForm->nama_lengkap;
                    if ($oldNik !== $this->personalForm->nik)
                        $changes2[] = 'NIK: ' . ($oldNik ?: '-') . ' → ' . ($this->personalForm->nik ?: '-');
                    if ($oldNisn !== $this->personalForm->nisn)
                        $changes2[] = 'NISN: ' . ($oldNisn ?: '-') . ' → ' . ($this->personalForm->nisn ?: '-');
                    if (!empty($changes2)) $this->appendStudentEditLog($s, 2, $changes2);
                    elseif ($s->wasChanged()) $this->appendStudentEditLog($s, 2, ['Data pribadi diperbarui']);

                    // Sync ke distance_measurements jika ada DM link
                    if ($s->distance_measurement_id) {
                        $dm = DistanceMeasurement::find($s->distance_measurement_id);
                        if ($dm) {
                            $dmChanges = [];
                            if ($dm->nama_lengkap !== $this->personalForm->nama_lengkap)
                                $dmChanges[] = 'Nama: ' . $dm->nama_lengkap . ' → ' . $this->personalForm->nama_lengkap;
                            if ($oldNik !== $this->personalForm->nik)
                                $dmChanges[] = 'NIK: ' . ($oldNik ?: '-') . ' → ' . ($this->personalForm->nik ?: '-');
                            if ($oldNisn !== $this->personalForm->nisn)
                                $dmChanges[] = 'NISN: ' . ($oldNisn ?: '-') . ' → ' . ($this->personalForm->nisn ?: '-');

                            if (!empty($dmChanges)) {
                                $logDm = '[' . now()->format('d/m/Y H:i') . '] '
                                    . auth()->user()->name
                                    . ' (data-siswa): ' . implode('; ', $dmChanges);
                                $dm->update([
                                    'nama_lengkap' => $this->personalForm->nama_lengkap,
                                    'nik'          => $this->personalForm->nik,
                                    'nisn'         => $this->personalForm->nisn,
                                    'keterangan'   => trim(ltrim(($dm->keterangan ?? '') . "\n" . $logDm)),
                                ]);
                            }
                        }
                    }
                    break;

                case 3:
                    $this->addressForm->validate();
                    $s->update($this->addressForm->all());
                    $this->appendStudentEditLog($s, 3, ['Data alamat & kontak diperbarui']);
                    break;

                case 4:
                    $this->parentForm->validate();
                    if ($s->parent) $s->parent()->update($this->parentForm->all());
                    else $s->parent()->create($this->parentForm->all());
                    $this->appendStudentEditLog($s, 4, ['Data orang tua/wali diperbarui']);
                    break;

                case 5:
                    $this->periodicForm->validate();
                    $oldJarak = $s->jarak_sekolah_meter;
                    $s->update($this->periodicForm->all());
                    $changes5 = [];
                    if ((string)$oldJarak !== (string)$this->periodicForm->jarak_sekolah_meter)
                        $changes5[] = 'Jarak Sekolah: ' . ($oldJarak ?? '-') . 'm → ' . ($this->periodicForm->jarak_sekolah_meter ?? '-') . 'm';
                    $this->appendStudentEditLog($s, 5, $changes5 ?: ['Data berkala (tinggi, berat, dll) diperbarui']);
                    break;

                case 6:
                    $this->academicForm->calculateTotalScore($this->bobotRapot, $this->bobotTka);
                    if ($s->grade) $s->grade()->update($this->academicForm->grade_data);
                    else $s->grade()->create($this->academicForm->grade_data);
                    $this->saveAchievementsToDb($s);
                    $this->appendStudentEditLog($s, 6, ['Data nilai & prestasi akademik diperbarui']);
                    break;

                case 7:
                    $s->update([
                        'punya_kip'          => $this->docForm->punya_kip,
                        'nomor_kip'          => $this->docForm->nomor_kip,
                        'penerima_kip'       => $this->docForm->penerima_kip,
                        'alasan_menolak_pip' => $this->docForm->alasan_menolak_pip,
                    ]);
                    $this->appendStudentEditLog($s, 7, ['Data KIP/PIP & kesejahteraan diperbarui']);
                    break;
            }
        });
        session()->flash('step_success', 'Data berhasil disimpan.');
    }

    /**
     * Sync achievements_data ke DB: hapus yang lama, buat ulang yang baru.
     */
    protected function saveAchievementsToDb(Student $s): void
    {
        $s->achievements()->delete();
        $folder = 'student-docs/' . Str::slug($s->nama_lengkap . ' ' . $s->nisn);

        foreach ($this->academicForm->achievements_data as $index => $ach) {
            $hasName   = !empty(trim($ach['nama_lomba'] ?? ''));
            $hasTingkat = !empty($ach['tingkat'] ?? '');

            if ($hasName || $hasTingkat) {
                $s->achievements()->create([
                    'nama_lomba' => $hasName ? $ach['nama_lomba'] : $ach['tingkat'],
                    'tingkat'    => !empty($ach['tingkat']) ? $ach['tingkat'] : '',
                    'tahun'      => $ach['tahun']     ?? date('Y'),
                    'peringkat'  => !empty($ach['peringkat']) ? $ach['peringkat'] : '',
                    'jenis'      => $ach['jenis']     ?? 'Perorangan',
                    'skor'       => $ach['skor']      ?? 0,
                ]);

                // Simpan Piagam Prestasi baru jika diunggah
                if (!empty($ach['file_piagam'])) {
                    $jenisDok = 'Piagam Prestasi ' . ($index + 1);
                    $oldDoc = $s->documents()->where('jenis_dokumen', $jenisDok)->first();
                    if ($oldDoc) {
                        if ($oldDoc->file_path && Storage::disk('public')->exists($oldDoc->file_path)) {
                            Storage::disk('public')->delete($oldDoc->file_path);
                        }
                        $oldDoc->delete();
                    }
                    $path = $this->storeCompressedFile($ach['file_piagam'], $folder, $s, $jenisDok);
                    $s->documents()->create(['jenis_dokumen' => $jenisDok, 'file_path' => $path]);
                }
            }
        }

        $s->load(['achievements', 'documents']);
        // Re-populate form agar akademik konsisten
        $this->academicForm->achievements_data = $s->achievements->map(fn($a) => [
            'nama_lomba'  => $a->nama_lomba,
            'tingkat'     => $a->tingkat,
            'tahun'       => $a->tahun,
            'peringkat'   => $a->peringkat,
            'jenis'       => $a->jenis ?? 'Perorangan',
            'skor'        => $a->skor,
            'file_piagam' => null,
        ])->toArray();
    }

    private function storeCompressedFile($file, string $folder, Student $student, string $type = 'berkas'): string
    {
        $ext  = strtolower($file->extension());
        $base = Str::slug($type) . '-' . Str::slug(explode(' ', $student->nama_lengkap)[0]) . '-' . $student->nisn . '-' . time();
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            try {
                $img = \Intervention\Image\ImageManager::gd()->read($file->getRealPath());
                if ($img->width() > 1200) $img->scale(width: 1200);
                $path = $folder . '/' . $base . '.jpg';
                Storage::disk('public')->put($path, (string)$img->toJpeg(75));
                return $path;
            } catch (\Exception $e) {
                // Fallback ke simpan biasa
            }
        }
        return $file->storeAs($folder, $base . '.' . $ext, 'public');
    }
}
