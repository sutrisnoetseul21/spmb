<?php
namespace App\Livewire\Panitia\Traits;

use App\Models\SchoolInfo;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;

trait HandlesSchoolInfo
{
    public $schoolInfoId;
    public $nama_sekolah, $npsn, $alamat, $kelurahan, $kecamatan, $kabupaten_kota, $provinsi, $kode_pos, $telepon, $email, $website, $kepala_sekolah, $nip_ks, $nama_ketua_panitia, $nip_ketua_panitia, $daya_tampung;
    public $logo, $currentLogo;
    public $logo_kanan, $currentLogoKanan;

    // Academic Year Fields
    public $ay_id, $ay_nama, $ay_tahun_mulai, $ay_tahun_selesai;

    public function saveSchoolInfo()
    {
        $this->validate();

        $school = SchoolInfo::find($this->schoolInfoId);

        if (!Auth::user()->hasRole('superadmin')) {
            $this->nama_sekolah = $school->nama_sekolah;
            $this->npsn = $school->npsn;
        }
        
        $updateData = [
            'nama_sekolah' => $this->nama_sekolah,
            'npsn' => $this->npsn,
            'alamat' => $this->alamat,
            'kelurahan' => $this->kelurahan,
            'kecamatan' => $this->kecamatan,
            'kabupaten_kota' => $this->kabupaten_kota,
            'provinsi' => $this->provinsi,
            'kode_pos' => $this->kode_pos,
            'telepon' => $this->telepon,
            'email' => $this->email,
            'website' => $this->website,
            'kepala_sekolah' => $this->kepala_sekolah,
            'nip_ks' => $this->nip_ks,
            'nama_ketua_panitia' => $this->nama_ketua_panitia,
            'nip_ketua_panitia' => $this->nip_ketua_panitia,
            'daya_tampung' => $this->daya_tampung,
        ];

        if ($this->logo) {
            try {
                $logoName = 'logo_' . time() . '.' . $this->logo->extension();
                $path = $this->logo->storeAs('school', $logoName, 'public');
                $manager = new ImageManager(new Driver());
                $fullPath = Storage::disk('public')->path($path);
                if (file_exists($fullPath)) {
                    $image = $manager->read($fullPath);
                    if ($image->width() > 1920) $image->scale(width: 1920);
                    $image->toJpeg(80)->save($fullPath);
                }
                $updateData['logo'] = 'school/' . $logoName;
                $this->currentLogo = $updateData['logo'];
                $this->logo = null;
            } catch (\Exception $e) {
                session()->flash('error', 'Gagal menyimpan logo: ' . $e->getMessage());
                return;
            }
        }

        if ($this->logo_kanan) {
            try {
                $logoName = 'logo_kanan_' . time() . '.' . $this->logo_kanan->extension();
                $path = $this->logo_kanan->storeAs('school', $logoName, 'public');
                $manager = new ImageManager(new Driver());
                $fullPath = Storage::disk('public')->path($path);
                if (file_exists($fullPath)) {
                    $image = $manager->read($fullPath);
                    if ($image->width() > 1920) $image->scale(width: 1920);
                    $image->toJpeg(80)->save($fullPath);
                }
                $updateData['logo_kanan'] = 'school/' . $logoName;
                $this->currentLogoKanan = $updateData['logo_kanan'];
                $this->logo_kanan = null;
            } catch (\Exception $e) {
                session()->flash('error', 'Gagal menyimpan logo kanan: ' . $e->getMessage());
                return;
            }
        }

        $school->update($updateData);

        // Update Academic Year
        if ($this->ay_id) {
            $ay = \App\Models\AcademicYear::find($this->ay_id);
            if ($ay) {
                $ay->update([
                    'nama' => $this->ay_nama,
                    'tahun_mulai' => $this->ay_tahun_mulai,
                    'tahun_selesai' => $this->ay_tahun_selesai,
                ]);
                
                // Link school to this academic year
                $school->academicYears()->syncWithoutDetaching([$ay->id]);
                
                $this->activeAcademicYearName = $this->ay_nama; // Update display name
            }
        }

        session()->flash('success', 'Profil sekolah dan tahun pelajaran berhasil diperbarui.');
    }
}
