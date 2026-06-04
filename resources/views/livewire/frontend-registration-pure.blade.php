<div class="wizard-container">
    @if($isBlocked)
        <div class="step-content text-center py-12 animate-in fade-in zoom-in duration-500">
            <div style="font-size: 5rem; margin-bottom: 2rem;">🛑</div>
            <h3 class="step-title" style="margin-bottom: 1rem;">Fitur Pendaftaran Panitia Ditutup</h3>
            <p style="color: #64748b; font-weight: 500; max-width: 28rem; margin: 0 auto 2.5rem; line-height: 1.6;">
                Mohon maaf, penginputan data siswa baru oleh panitia saat ini dinonaktifkan sementara oleh Admin. Silakan hubungi koordinator pendaftaran untuk informasi lebih lanjut.
            </p>
            <a href="{{ route('dashboard-panitia') }}" style="display: inline-flex; align-items: center; gap: 0.75rem; padding: 0.9rem 2rem; border-radius: 1.25rem; background: #1e293b; color: white; font-weight: 800; font-size: 0.95rem; text-decoration: none; transition: all 0.2s;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Kembali ke Beranda
            </a>
        </div>
    @else
    <!-- Stepper Navigation -->
    <div class="wizard-stepper">
        @for($i = 1; $i <= $totalSteps; $i++)
            <div class="step-item {{ $currentStep == $i ? 'active' : ($currentStep > $i ? 'completed' : '') }}">
                <div class="step-circle">{{ $i }}</div>
                <span class="step-label">
                    @if($i == 1) Jalur @elseif($i == 2) Data Diri @elseif($i == 3) Alamat @elseif($i == 4) Orang Tua @elseif($i == 5) Nilai @else Berkas @endif
                </span>
                @if($i < $totalSteps) <div class="step-line"></div> @endif
            </div>
        @endfor
    </div>

    <!-- Step 1: Pendaftaran -->
    @if($currentStep == 1)
        <div class="step-content">
            <h3 class="step-title">Informasi Pendaftaran</h3>
            
            <div class="form-grid">
                <div class="form-group">
                    <label>Sekolah Tujuan</label>
                    <input type="text" wire:model="school_name" disabled class="form-input disabled">
                </div>
                <div class="form-group">
                    <label>Tahun Pelajaran</label>
                    <input type="text" wire:model="academic_year_name" disabled class="form-input disabled">
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Jalur Pendaftaran</label>
                    <select wire:model="admission_path_id" class="form-input @error('admission_path_id') is-invalid @enderror">
                        <option value="">Pilih Jalur</option>
                        @foreach($admissionPaths as $path)
                            <option value="{{ $path->id }}">{{ $path->nama }}</option>
                        @endforeach
                    </select>
                    @error('admission_path_id') <span class="error-text">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Sekolah Asal (SD/MI)</label>
                    <select wire:model="school_of_origin_id" class="form-input @error('school_of_origin_id') is-invalid @enderror">
                        <option value="">Pilih Sekolah Asal</option>
                        @foreach($schoolsOfOrigin as $school)
                            <option value="{{ $school->id }}">{{ $school->nama }}</option>
                        @endforeach
                    </select>
                    @error('school_of_origin_id') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-grid-3">
                <div class="form-group">
                    <label>No. Pendaftaran</label>
                    <input type="text" wire:model="no_pendaftaran" class="form-input" placeholder="Otomatis/Manual">
                </div>
                <div class="form-group">
                    <label>Tanggal Mendaftar</label>
                    <select wire:model="tanggal_mendaftar" class="form-input">
                        @foreach($registrationDates as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Status Seleksi</label>
                    <select wire:model="status_seleksi" class="form-input">
                        <option value="draft">Draft</option>
                        <option value="verified">Verifikasi</option>
                    </select>
                </div>
            </div>
        </div>
    @endif

    <!-- Step 2: Data Diri -->
    @if($currentStep == 2)
        <div class="step-content">
            <h3 class="step-title">Identitas Peserta</h3>
            <div class="form-group mb-4">
                <label>Nama Lengkap (Sesuai Ijazah)</label>
                <input type="text" wire:model="nama_lengkap" class="form-input @error('nama_lengkap') is-invalid @enderror" placeholder="Contoh: AHMAD SUBAGJO">
                @error('nama_lengkap') <span class="error-text">{{ $message }}</span> @enderror
            </div>
            <div class="form-grid-3">
                <div class="form-group">
                    <label>NISN</label>
                    <input type="text" wire:model="nisn" class="form-input @error('nisn') is-invalid @enderror" placeholder="10 Digit Nomor Induk">
                    @error('nisn') <span class="error-text">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>NIK</label>
                    <input type="text" wire:model="nik" class="form-input @error('nik') is-invalid @enderror" placeholder="16 Digit NIK">
                    @error('nik') <span class="error-text">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Nomor KK</label>
                    <input type="text" wire:model="no_kk" class="form-input" placeholder="16 Digit No. KK">
                </div>
            </div>
            <div class="form-grid-3">
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select wire:model="jenis_kelamin" class="form-input">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Agama</label>
                    <select wire:model="agama" class="form-input">
                        <option value="">Pilih Agama</option>
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Katolik">Katolik</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Budha">Budha</option>
                        <option value="Khonghucu">Khonghucu</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>No. Registrasi Akta Lahir</label>
                    <input type="text" wire:model="no_reg_akta" class="form-input" placeholder="No. Akta">
                </div>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Tempat Lahir</label>
                    <input type="text" wire:model="tempat_lahir" class="form-input @error('tempat_lahir') is-invalid @enderror">
                    @error('tempat_lahir') <span class="error-text">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date" wire:model="tanggal_lahir" class="form-input @error('tanggal_lahir') is-invalid @enderror">
                    @error('tanggal_lahir') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="form-grid-3">
                <div class="form-group">
                    <label>Jumlah Saudara Kandung</label>
                    <input type="number" wire:model="jumlah_saudara_kandung" class="form-input">
                </div>
                <div class="form-group">
                    <label>Anak Ke-</label>
                    <input type="number" wire:model="anak_ke" class="form-input">
                </div>
                <div class="form-group">
                    <label>No. HP / WhatsApp</label>
                    <input type="text" wire:model="no_hp" class="form-input @error('no_hp') is-invalid @enderror" placeholder="08xxxxxxxx">
                    @error('no_hp') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="form-group mb-4">
                <label>Email (Opsional)</label>
                <input type="email" wire:model="email" class="form-input" placeholder="alamat@email.com">
            </div>
        </div>
    @endif

    <!-- Step 3: Alamat & Kontak -->
    @if($currentStep == 3)
        <div class="step-content">
            <h3 class="step-title">Alamat & Kontak</h3>
            <div class="form-group mb-4">
                <label>Alamat Jalan / Rumah</label>
                <textarea wire:model="alamat_jalan" class="form-input @error('alamat_jalan') is-invalid @enderror" rows="2" placeholder="Jl. Raya No. 123..."></textarea>
                @error('alamat_jalan') <span class="error-text">{{ $message }}</span> @enderror
            </div>
            <div class="form-grid-3">
                <div class="form-group">
                    <label>Dusun</label>
                    <input type="text" wire:model="dusun" class="form-input">
                </div>
                <div class="form-group">
                    <label>RT</label>
                    <input type="number" wire:model="rt" class="form-input">
                </div>
                <div class="form-group">
                    <label>RW</label>
                    <input type="number" wire:model="rw" class="form-input">
                </div>
            </div>
            <div class="form-grid-3">
                <div class="form-group">
                    <label>Desa/Kelurahan</label>
                    <input type="text" wire:model="desa_kelurahan" class="form-input">
                </div>
                <div class="form-group">
                    <label>Kecamatan</label>
                    <input type="text" wire:model="kecamatan" class="form-input">
                </div>
                <div class="form-group">
                    <label>Kabupaten/Kota</label>
                    <input type="text" wire:model="kabupaten_kota" class="form-input">
                </div>
            </div>
            <div class="form-grid-3">
                <div class="form-group">
                    <label>Kode POS</label>
                    <input type="text" wire:model="kodepos" class="form-input" placeholder="Kode Pos">
                </div>
                <div class="form-group">
                    <label>Tempat Tinggal</label>
                    <select wire:model="tempat_tinggal" class="form-input">
                        <option value="01) Bersama orang tua">01) Bersama orang tua</option>
                        <option value="02) Wali">02) Wali</option>
                        <option value="03) Kos">03) Kos</option>
                        <option value="04) Asrama">04) Asrama</option>
                        <option value="05) Panti Asuhan">05) Panti Asuhan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Transportasi</label>
                    <select wire:model="mode_transportasi" class="form-input">
                        <option value="Bersepeda">Bersepeda</option>
                        <option value="Kendaraan Bermotor">Kendaraan Bermotor</option>
                        <option value="Mobil">Mobil</option>
                        <option value="Transportasi Umum">Transportasi Umum</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label>No. HP / WhatsApp Peserta</label>
                    <input type="text" wire:model="no_hp" class="form-input" placeholder="08xxxxxxxx">
                </div>
                <div class="form-group">
                    <label>No. HP Orang Tua (Emergency)</label>
                    <input type="text" wire:model="no_hp_ortu" class="form-input" placeholder="08xxxxxxxx">
                </div>
            </div>
        </div>
    @endif

    <!-- Step 4: Orang Tua -->
    @if($currentStep == 4)
        <div class="step-content">
            <h3 class="step-title">Data Orang Tua</h3>
            <div class="parent-card">
                <h4 class="parent-label ayah">Ayah Kandung</h4>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Ayah</label>
                        <input type="text" wire:model="parent_data.nama_ayah" class="form-input">
                    </div>
                    <div class="form-group">
                        <label>NIK Ayah</label>
                        <input type="text" wire:model="parent_data.nik_ayah" class="form-input">
                    </div>
                </div>
                <div class="form-grid-3">
                    <div class="form-group">
                        <label>Thn Lahir</label>
                        <input type="number" wire:model="parent_data.tahun_lahir_ayah" class="form-input">
                    </div>
                    <div class="form-group">
                        <label>Pendidikan</label>
                        <select wire:model="parent_data.pendidikan_ayah" class="form-input">
                            <option value="">Pilih</option>
                            <option value="SD">SD</option>
                            <option value="SMP">SMP</option>
                            <option value="SMA">SMA</option>
                            <option value="S1">S1</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Penghasilan</label>
                        <select wire:model="parent_data.penghasilan_ayah" class="form-input">
                            <option value="">Pilih</option>
                            <option value="<500k">< 500rb</option>
                            <option value="500k-1m">500rb-1jt</option>
                            <option value="1m-2m">1jt-2jt</option>
                            <option value=">2m">> 2jt</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="parent-card">
                <h4 class="parent-label ibu">Ibu Kandung</h4>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Ibu</label>
                        <input type="text" wire:model="parent_data.nama_ibu" class="form-input">
                    </div>
                    <div class="form-group">
                        <label>NIK Ibu</label>
                        <input type="text" wire:model="parent_data.nik_ibu" class="form-input">
                    </div>
                </div>
                <div class="form-grid-3">
                    <div class="form-group">
                        <label>Thn Lahir</label>
                        <input type="number" wire:model="parent_data.tahun_lahir_ibu" class="form-input">
                    </div>
                    <div class="form-group">
                        <label>Pendidikan</label>
                        <select wire:model="parent_data.pendidikan_ibu" class="form-input">
                            <option value="">Pilih</option>
                            <option value="SD">SD</option>
                            <option value="SMP">SMP</option>
                            <option value="SMA">SMA</option>
                            <option value="S1">S1</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Penghasilan</label>
                        <select wire:model="parent_data.penghasilan_ibu" class="form-input">
                            <option value="">Pilih</option>
                            <option value="<500k">< 500rb</option>
                            <option value="500k-1m">500rb-1jt</option>
                            <option value="1m-2m">1jt-2jt</option>
                            <option value=">2m">> 2jt</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="parent-card">
                <div class="section-header">
                    <h4 class="parent-label wali">Data Wali (Opsional)</h4>
                    <div class="copy-actions">
                        <span class="copy-text">Salin dari:</span>
                        <button type="button" wire:click="copyParentToWali('ayah')" class="btn-copy">Ayah</button>
                        <button type="button" wire:click="copyParentToWali('ibu')" class="btn-copy">Ibu</button>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Wali</label>
                        <input type="text" wire:model="parent_data.nama_wali" class="form-input">
                    </div>
                    <div class="form-group">
                        <label>NIK Wali</label>
                        <input type="text" wire:model="parent_data.nik_wali" class="form-input">
                    </div>
                </div>
                <div class="form-grid-3">
                    <div class="form-group">
                        <label>Thn Lahir</label>
                        <input type="number" wire:model="parent_data.tahun_lahir_wali" class="form-input">
                    </div>
                    <div class="form-group">
                        <label>Pendidikan</label>
                        <select wire:model="parent_data.pendidikan_wali" class="form-input">
                            <option value="">Pilih</option>
                            <option value="SD">SD</option>
                            <option value="SMP">SMP</option>
                            <option value="SMA">SMA</option>
                            <option value="S1">S1</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Penghasilan</label>
                        <select wire:model="parent_data.penghasilan_wali" class="form-input">
                            <option value="">Pilih</option>
                            <option value="<500k">< 500rb</option>
                            <option value="500k-1m">500rb-1jt</option>
                            <option value="1m-2m">1jt-2jt</option>
                            <option value=">2m">> 2jt</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Step 5: Nilai & Akademik -->
    @if($currentStep == 5)
        <div class="step-content">
            <h3 class="step-title">Nilai & Akademik</h3>
            <div class="score-summary" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; margin-bottom: 2.5rem;">
                <div class="score-card">
                    <span class="score-label">Rata-rata Rapor</span>
                    <input type="number" step="0.01" wire:model.live="grade_data.rata_rata_rapor" class="form-input score-input">
                </div>
                <div class="score-card">
                    <span class="score-label">Total Skor Akhir</span>
                    <span class="score-value" style="font-size: 1.75rem; font-weight: 800; color: #2563eb; display: block; margin-top: 0.5rem;">{{ number_format($grade_data['skor_akhir'], 2) }}</span>
                </div>
            </div>

            <div class="score-summary" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; margin-bottom: 2.5rem;">
                <div class="score-card">
                    <span class="score-label">Nilai TKA MTK</span>
                    <input type="number" step="0.01" wire:model.live="grade_data.nilai_tka_mtk" class="form-input score-input">
                </div>
                <div class="score-card">
                    <span class="score-label">Nilai TKA B.Indo</span>
                    <input type="number" step="0.01" wire:model.live="grade_data.nilai_tka_bindo" class="form-input score-input">
                </div>
            </div>

            <div class="achievements-section">
                <div class="section-header">
                    <h4>Data Prestasi</h4>
                    <button type="button" wire:click="addAchievement" class="btn-add-mini">+ Tambah Prestasi</button>
                </div>
                
                @foreach($achievements_data as $index => $achievement)
                    <div class="repeater-item">
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Nama Lomba / Prestasi</label>
                                <input type="text" wire:model="achievements_data.{{ $index }}.nama_lomba" class="form-input" placeholder="Contoh: Juara 1 Karate">
                            </div>
                            <div class="form-group">
                                <label>Tingkat</label>
                                <select wire:model="achievements_data.{{ $index }}.tingkat" class="form-input">
                                    <option value="">-- Pilih --</option>
                                    <option value="Kecamatan">Kecamatan</option>
                                    <option value="Kabupaten/Kota">Kabupaten/Kota</option>
                                    <option value="Provinsi">Provinsi</option>
                                    <option value="Nasional">Nasional</option>
                                    <option value="Internasional">Internasional</option>
                                    <option value="Kepemimpinan Organisasi">Kepemimpinan Organisasi</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-grid-3">
                            <div class="form-group">
                                <label>Tahun</label>
                                <input type="number" wire:model="achievements_data.{{ $index }}.tahun" class="form-input">
                            </div>
                            <div class="form-group">
                                <label>Peringkat</label>
                                <select wire:model="achievements_data.{{ $index }}.peringkat" class="form-input">
                                    <option value="">-- Pilih --</option>
                                    <option value="Juara 1">Juara 1</option>
                                    <option value="Juara 2">Juara 2</option>
                                    <option value="Juara 3">Juara 3</option>
                                    <option value="Harapan">Harapan</option>
                                    <option value="Ketua Pratama">Ketua Pratama / Pimpinan Regu Utama</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Skor</label>
                                <input type="number" wire:model.live="achievements_data.{{ $index }}.skor" class="form-input">
                            </div>
                        </div>
                        <button type="button" wire:click="removeAchievement({{ $index }})" class="btn-remove">&times; Hapus</button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Step 6: Berkas -->
    @if($currentStep == 6)
        <div class="step-content">
            <h3 class="step-title">Unggah Berkas & Bantuan</h3>
            
            <!-- Dokumen Repeater -->
            <div class="achievements-section mb-4">
                <div class="section-header">
                    <h4>Berkas Dokumen (KK, Akta, Ijazah, dll)</h4>
                    <button type="button" wire:click="addDocument" class="btn-add-mini">+ Tambah Berkas</button>
                </div>
                
                <div class="documents-grid-v2">
                    @foreach($documents_data as $index => $doc)
                        <div class="repeater-item doc-item">
                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Jenis Dokumen</label>
                                    <select wire:model="documents_data.{{ $index }}.jenis_dokumen" class="form-input">
                                        <option value="KK">Kartu Keluarga</option>
                                        <option value="Akta">Akta Kelahiran</option>
                                        <option value="Ijazah">Ijazah / SKL</option>
                                        <option value="Rapor">Rapor</option>
                                        <option value="KIP">Kartu PIP/KIP</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Pilih File</label>
                                    <input type="file" wire:model="documents_data.{{ $index }}.file_path" class="form-input">
                                </div>
                            </div>
                            <button type="button" wire:click="removeDocument({{ $index }})" class="btn-remove">&times;</button>
                        </div>
                    @endforeach
                </div>
                @if(empty($documents_data))
                    <div class="empty-state">Belum ada berkas ditambahkan. Klik tombol di atas untuk menambah.</div>
                @endif
            </div>

            <!-- PIP/KIP Toggle -->
            <div class="parent-card mb-4">
                <div class="section-header">
                    <h4 class="sub-title" style="margin-bottom:0">Status Kepemilikan PIP/KIP</h4>
                    <div class="toggle-group">
                        <button type="button" wire:click="toggleKip(true)" class="btn-toggle {{ $punya_kip ? 'active green' : '' }}">Ya, Punya</button>
                        <button type="button" wire:click="toggleKip(false)" class="btn-toggle {{ !$punya_kip ? 'active red' : '' }}">Tidak Punya</button>
                    </div>
                </div>

                @if($punya_kip)
                    <div class="form-grid mt-4" style="animation: slideDown 0.3s ease-out;">
                        <div class="form-group">
                            <label>Nomor KIP</label>
                            <input type="text" wire:model="nomor_kip" class="form-input" placeholder="Masukkan nomor kartu">
                        </div>
                        <div class="form-group">
                            <label>Status Penerimaan</label>
                            <select wire:model="penerima_kip" class="form-input">
                                <option value="1">Tetap Menerima</option>
                                <option value="0">Menolak</option>
                            </select>
                        </div>
                    </div>
                @endif
            </div>
            
            <div class="welfare-section">
                <div class="section-header">
                    <h4>Kartu Bantuan (KIP/PKH)</h4>
                    <button type="button" wire:click="addWelfare" class="btn-add-mini">+ Tambah Kartu</button>
                </div>
                @foreach($welfares_data as $index => $welfare)
                    <div class="repeater-item">
                        <div class="form-grid-3">
                            <div class="form-group">
                                <label>Jenis</label>
                                <select wire:model="welfares_data.{{ $index }}.jenis" class="form-input">
                                    <option value="01) PKH">PKH</option>
                                    <option value="02) PIP">PIP/KIP</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Nomor Kartu</label>
                                <input type="text" wire:model="welfares_data.{{ $index }}.nomor_kartu" class="form-input">
                            </div>
                            <button type="button" wire:click="removeWelfare({{ $index }})" class="btn-remove-inline">Hapus</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="alert alert-danger mb-4">
            {{ session('error') }}
        </div>
    @endif

    <!-- Navigation Buttons -->
    <div class="wizard-actions">
        @if($currentStep > 1)
            <button wire:click="prevStep" class="btn-prev">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Sebelumnya
            </button>
        @else
            <div></div>
        @endif

        @if($currentStep < $totalSteps)
            <button wire:click="nextStep" class="btn-next">
                Selanjutnya
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
        @else
            <button wire:click="save" wire:loading.attr="disabled" class="btn-submit">
                <span wire:loading.remove>Simpan Pendaftaran</span>
                <span wire:loading>Memproses...</span>
            </button>
        @endif
    </div>
    @endif

    <style>
        .alert-danger { background: #fee2e2; border: 1px solid #ef4444; color: #b91c1c; padding: 1rem; border-radius: 1rem; font-weight: 600; font-size: 0.9rem; }
        .wizard-stepper { display: flex; justify-content: space-between; margin-bottom: 3.5rem; position: relative; padding: 0 1rem; }
        .step-item { flex: 1; display: flex; flex-direction: column; align-items: center; position: relative; z-index: 1; }
        .step-circle { 
            width: 38px; height: 38px; border-radius: 50%; background: #f1f5f9; border: 2px solid #e2e8f0;
            display: flex; align-items: center; justify-content: center; font-weight: 800; color: #94a3b8;
            margin-bottom: 0.75rem; transition: all 0.3s;
        }
        .step-label { font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.025em; }
        .step-line { position: absolute; top: 18px; left: calc(50% + 25px); width: calc(100% - 50px); height: 2px; background: #e2e8f0; z-index: -1; }

        .step-item.active .step-circle { background: var(--primary); border-color: var(--primary); color: white; box-shadow: 0 0 15px rgba(37, 99, 235, 0.4); }
        .step-item.active .step-label { color: var(--primary); }
        .step-item.completed .step-circle { background: #10b981; border-color: #10b981; color: white; }
        .step-item.completed .step-line { background: #10b981; }

        .step-title { font-size: 1.5rem; font-weight: 800; color: #1e293b; margin-bottom: 2rem; }
        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem; }
        .form-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 1.5rem; }
        .form-group { display: flex; flex-direction: column; gap: 0.5rem; }
        .form-group label { font-size: 0.85rem; font-weight: 700; color: #475569; }
        
        .form-input {
            padding: 0.85rem 1.15rem; border-radius: 1rem; border: 1px solid #e2e8f0; background: #f8fafc;
            font-family: inherit; font-size: 0.95rem; font-weight: 500; transition: all 0.2s;
        }
        .form-input:focus { outline: none; border-color: var(--primary); background: white; box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }
        .form-input.is-invalid { border-color: #ef4444; background: #fef2f2; }
        .error-text { font-size: 0.75rem; color: #ef4444; font-weight: 600; }

        .parent-card { background: #f8fafc; padding: 1.5rem; border-radius: 1.5rem; border: 1px solid #e2e8f0; margin-bottom: 1.5rem; }
        .parent-label { font-size: 0.9rem; font-weight: 800; text-transform: uppercase; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem; }
        .parent-label.ayah { color: #2563eb; }
        .parent-label.ibu { color: #db2777; }
        .parent-label.wali { color: #7c3aed; }

        .copy-actions { display: flex; align-items: center; gap: 0.5rem; }
        .copy-text { font-size: 0.7rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; }
        .btn-copy { 
            background: #f1f5f9; border: 1px solid #e2e8f0; padding: 0.35rem 0.75rem; 
            border-radius: 0.5rem; font-size: 0.7rem; font-weight: 800; cursor: pointer; color: #475569;
            transition: all 0.2s;
        }
        .btn-copy:hover { background: #e2e8f0; color: #0f172a; border-color: #cbd5e1; }

        .toggle-group { display: flex; gap: 0.5rem; background: #f1f5f9; padding: 0.35rem; border-radius: 0.85rem; }
        .btn-toggle { 
            padding: 0.5rem 1.25rem; border: none; border-radius: 0.65rem; font-weight: 700; 
            font-size: 0.85rem; cursor: pointer; background: transparent; color: #64748b;
            transition: all 0.2s;
        }
        .btn-toggle.active.green { background: #10b981; color: white; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2); }
        .btn-toggle.active.red { background: #ef4444; color: white; box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.2); }

        .doc-item { border-left: 4px solid var(--primary); }
        .empty-state { text-align: center; padding: 2rem; background: #f8fafc; border: 2px dashed #e2e8f0; border-radius: 1.5rem; color: #94a3b8; font-size: 0.9rem; font-weight: 600; }

        @keyframes slideDown { from { transform: translateY(-10px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        .score-summary { display: flex; gap: 1.5rem; margin-bottom: 2.5rem; }
        .score-card { flex: 1; background: #ffffff; border: 1px solid #e2e8f0; padding: 1.25rem; border-radius: 1.25rem; display: flex; flex-direction: column; gap: 0.5rem; }
        .score-card.highlight { background: #eff6ff; border-color: #2563eb; }
        .score-label { font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase; }
        .score-value { font-size: 1.75rem; font-weight: 800; color: #2563eb; }
        .score-input { font-size: 1.25rem; font-weight: 800; color: #0f172a; text-align: center; }

        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .section-header h4 { font-size: 1rem; font-weight: 800; color: #1e293b; }
        .btn-add-mini { background: #eff6ff; color: #2563eb; border: none; padding: 0.5rem 1rem; border-radius: 0.75rem; font-weight: 700; cursor: pointer; font-size: 0.85rem; }
        
        .repeater-item { position: relative; background: #ffffff; border: 1px solid #e2e8f0; padding: 1.25rem; border-radius: 1.25rem; margin-bottom: 1rem; }
        .btn-remove { position: absolute; top: 0.75rem; right: 0.75rem; color: #ef4444; background: none; border: none; font-weight: 700; cursor: pointer; }
        .btn-remove-inline { background: #fef2f2; color: #ef4444; border: none; padding: 0.5rem 1rem; border-radius: 0.75rem; font-weight: 700; cursor: pointer; }

        .doc-card { display: flex; justify-content: space-between; align-items: center; padding: 1.25rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 1.25rem; margin-bottom: 1rem; }
        .doc-info h5 { font-size: 0.95rem; font-weight: 800; color: #1e293b; }
        .doc-info p { font-size: 0.75rem; color: #64748b; }

        .wizard-actions { display: flex; justify-content: space-between; align-items: center; margin-top: 3.5rem; padding-top: 2rem; border-top: 1px solid #e2e8f0; }
        
        .btn-prev, .btn-next, .btn-submit {
            display: flex; align-items: center; gap: 0.75rem; padding: 0.9rem 1.75rem; border-radius: 1.25rem;
            font-weight: 800; font-size: 0.95rem; cursor: pointer; border: none; transition: all 0.2s;
        }
        .btn-prev { background: #f1f5f9; color: #475569; }
        .btn-next { background: var(--primary); color: white; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.2); }
        .btn-submit { background: #10b981; color: white; box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.2); }
        .btn-next:hover, .btn-submit:hover { transform: translateY(-2px); }
        
        .mb-4 { margin-bottom: 1.5rem; }
        .mt-4 { margin-top: 1.5rem; }

        /* Responsiveness for Mobile */
        @media (max-width: 768px) {
            .form-grid, .form-grid-3 {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            .form-card {
                padding: 1.5rem;
                border-radius: 1.5rem;
            }
            .step-title {
                font-size: 1.25rem;
                margin-bottom: 1.5rem;
            }
            .wizard-stepper {
                margin-bottom: 2rem;
            }
            .step-label {
                display: none; /* Sembunyikan teks label di HP agar tidak sempit */
            }
            .step-line {
                left: calc(50% + 15px);
                width: calc(100% - 30px);
            }
            .score-summary {
                flex-direction: column;
                gap: 1rem;
            }
            .wizard-actions {
                flex-direction: column-reverse;
                gap: 1rem;
            }
            .btn-prev, .btn-next, .btn-submit {
                width: 100%;
                justify-content: center;
            }
            .parent-card {
                padding: 1rem;
            }
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            .toggle-group {
                width: 100%;
            }
            .btn-toggle {
                flex: 1;
                text-align: center;
            }
        }
    </style>
</div>
