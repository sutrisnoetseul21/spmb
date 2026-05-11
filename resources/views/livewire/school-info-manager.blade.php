<div class="school-info-container">
    @if (session()->has('message'))
        <div class="alert-success">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            {{ session('message') }}
        </div>
    @endif

    <div class="header-section">
        <div class="header-meta">
            <h2 class="section-title">Informasi Sekolah</h2>
            <p class="section-desc">Atur identitas resmi, kontak, dan kapasitas penerimaan sekolah.</p>
        </div>
        @if(auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah']))
            <button wire:click="toggleEdit" class="btn-toggle {{ $isEditing ? 'btn-cancel' : 'btn-edit' }}">
                @if($isEditing)
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    Batal Ubah
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Ubah Data Sekolah
                @endif
            </button>
        @endif
    </div>

    <form wire:submit.prevent="save" class="modern-form">
        <!-- Section: Identitas -->
        <div class="form-section">
            <div class="section-header-mini">
                <div class="icon-box blue"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z" /></svg></div>
                <h4>Identitas Utama</h4>
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Sekolah</label>
                    <input type="text" wire:model="nama_sekolah" {{ !$isEditing ? 'disabled' : '' }} class="form-input {{ !$isEditing ? 'disabled' : '' }} @error('nama_sekolah') is-invalid @enderror" placeholder="Nama Resmi Sekolah">
                    @error('nama_sekolah') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>NPSN</label>
                    <input type="text" wire:model="npsn" {{ !$isEditing ? 'disabled' : '' }} class="form-input {{ !$isEditing ? 'disabled' : '' }} @error('npsn') is-invalid @enderror" placeholder="Nomor Pokok Sekolah Nasional">
                    @error('npsn') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Akreditasi</label>
                    <input type="text" wire:model="akreditasi" {{ !$isEditing ? 'disabled' : '' }} class="form-input {{ !$isEditing ? 'disabled' : '' }} @error('akreditasi') is-invalid @enderror" placeholder="Contoh: A">
                    @error('akreditasi') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Kepala Sekolah</label>
                    <input type="text" wire:model="kepala_sekolah" {{ !$isEditing ? 'disabled' : '' }} class="form-input {{ !$isEditing ? 'disabled' : '' }} @error('kepala_sekolah') is-invalid @enderror" placeholder="Nama Lengkap">
                    @error('kepala_sekolah') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Logo Sekolah (Kiri)</label>
                    @if($isEditing)
                        <input type="file" wire:model="logo" class="form-input @error('logo') is-invalid @enderror">
                        @error('logo') <span class="error-msg">{{ $message }}</span> @enderror
                    @else
                        <div class="logo-preview-mini">
                            @if($existingLogo)
                                <img src="{{ Storage::url($existingLogo) }}" alt="Logo">
                            @else
                                <span class="no-logo">No Logo</span>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="form-group">
                    <label>Logo Sekolah (Kanan)</label>
                    @if($isEditing)
                        <input type="file" wire:model="logo_kanan" class="form-input @error('logo_kanan') is-invalid @enderror">
                        @error('logo_kanan') <span class="error-msg">{{ $message }}</span> @enderror
                    @else
                        <div class="logo-preview-mini">
                            @if($existingLogoKanan)
                                <img src="{{ Storage::url($existingLogoKanan) }}" alt="Logo Kanan">
                            @else
                                <span class="no-logo">No Logo</span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Section: Kontak -->
        <div class="form-section">
            <div class="section-header-mini">
                <div class="icon-box purple"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg></div>
                <h4>Kontak & Alamat</h4>
            </div>
            
            <div class="form-group">
                <label>Alamat Lengkap</label>
                <textarea wire:model="alamat" {{ !$isEditing ? 'disabled' : '' }} class="form-input {{ !$isEditing ? 'disabled' : '' }} @error('alamat') is-invalid @enderror" rows="2"></textarea>
                @error('alamat') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="form-grid-3">
                <div class="form-group">
                    <label>WhatsApp / Telepon</label>
                    <input type="text" wire:model="telepon" {{ !$isEditing ? 'disabled' : '' }} class="form-input {{ !$isEditing ? 'disabled' : '' }} @error('telepon') is-invalid @enderror">
                    @error('telepon') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Email Resmi</label>
                    <input type="email" wire:model="email" {{ !$isEditing ? 'disabled' : '' }} class="form-input {{ !$isEditing ? 'disabled' : '' }} @error('email') is-invalid @enderror">
                    @error('email') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Situs Web</label>
                    <input type="text" wire:model="website" {{ !$isEditing ? 'disabled' : '' }} class="form-input {{ !$isEditing ? 'disabled' : '' }} @error('website') is-invalid @enderror">
                    @error('website') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-grid-3">
                <div class="form-group">
                    <label>Kecamatan</label>
                    <input type="text" wire:model="kecamatan" {{ !$isEditing ? 'disabled' : '' }} class="form-input {{ !$isEditing ? 'disabled' : '' }} @error('kecamatan') is-invalid @enderror">
                    @error('kecamatan') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Kabupaten/Kota</label>
                    <input type="text" wire:model="kabupaten_kota" {{ !$isEditing ? 'disabled' : '' }} class="form-input {{ !$isEditing ? 'disabled' : '' }} @error('kabupaten_kota') is-invalid @enderror">
                    @error('kabupaten_kota') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Kode Pos</label>
                    <input type="text" wire:model="kode_pos" {{ !$isEditing ? 'disabled' : '' }} class="form-input {{ !$isEditing ? 'disabled' : '' }} @error('kode_pos') is-invalid @enderror">
                    @error('kode_pos') <span class="error-msg">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Section: Kapasitas -->
        <div class="form-section">
            <div class="section-header-mini">
                <div class="icon-box green"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a5.946 5.946 0 00-.942 3.198l.001.031a6.204 6.204 0 00.128 1.157m13.782-12.289a3 3 0 11-4.682 2.72M4.457 5.277a3 3 0 114.682 2.72m.94 3.198a5.995 5.995 0 005.058-2.772m0 0a3 3 0 01-4.681-2.72m0 0a3 3 0 00-4.681 2.72m0 0a5.995 5.995 0 005.058 2.772" /></svg></div>
                <h4>Kapasitas Pendaftaran</h4>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Total Daya Tampung (Siswa)</label>
                    <input type="number" wire:model="daya_tampung" {{ !$isEditing ? 'disabled' : '' }} class="form-input {{ !$isEditing ? 'disabled' : '' }} @error('daya_tampung') is-invalid @enderror">
                    @error('daya_tampung') <span class="error-msg">{{ $message }}</span> @enderror
                    <p class="helper-text">Jumlah total siswa yang akan diterima tahun ini.</p>
                </div>
            </div>
        </div>

        @if($isEditing)
            <div class="form-actions-sticky">
                <button type="button" wire:click="toggleEdit" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary" wire:loading.attr="disabled">
                    <span wire:loading.remove>Simpan Perubahan</span>
                    <span wire:loading>Menyimpan...</span>
                </button>
            </div>
        @endif
    </form>

    <style>
        .school-info-container { position: relative; }
        
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .section-title { font-size: 2rem; font-weight: 800; color: #0f172a; letter-spacing: -0.02em; margin-bottom: 0.5rem; }
        .section-desc { font-size: 1rem; color: #64748b; font-weight: 500; }

        .btn-toggle {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.85rem 1.5rem; border-radius: 1.25rem;
            font-weight: 700; cursor: pointer; border: none; transition: all 0.2s;
        }

        .btn-edit { background: linear-gradient(135deg, #2563eb, #1d4ed8); color: white; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.2); }
        .btn-cancel { background: #f1f5f9; color: #475569; }
        .btn-toggle:hover { transform: translateY(-2px); }

        .modern-form { display: flex; flex-direction: column; gap: 3rem; }
        
        .form-section { background: #ffffff; border-radius: 1.5rem; }
        .section-header-mini { display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; }
        .section-header-mini h4 { font-size: 1.15rem; font-weight: 800; color: #1e293b; }
        
        .icon-box { width: 42px; height: 42px; border-radius: 0.85rem; display: flex; align-items: center; justify-content: center; }
        .icon-box svg { width: 22px; height: 22px; }
        .icon-box.blue { background: #eff6ff; color: #2563eb; }
        .icon-box.purple { background: #f5f3ff; color: #7c3aed; }
        .icon-box.green { background: #ecfdf5; color: #10b981; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem; }
        .form-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 1.5rem; }
        
        .form-group { display: flex; flex-direction: column; gap: 0.6rem; }
        .form-group label { font-size: 0.85rem; font-weight: 700; color: #475569; margin-left: 0.25rem; }
        
        .form-input {
            padding: 0.85rem 1.15rem; border-radius: 1rem;
            border: 1px solid #e2e8f0; background: #f8fafc;
            font-family: inherit; font-size: 0.95rem; font-weight: 500;
            transition: all 0.2s;
        }
        
        .form-input:focus { outline: none; border-color: #2563eb; background: white; box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }
        .form-input.disabled { background: #f1f5f9; color: #64748b; cursor: not-allowed; border-color: #e2e8f0; }

        .logo-preview-mini { width: 60px; height: 60px; border-radius: 0.75rem; overflow: hidden; background: #f1f5f9; display: flex; align-items: center; justify-content: center; }
        .logo-preview-mini img { width: 100%; height: 100%; object-fit: cover; }
        .no-logo { font-size: 0.65rem; color: #94a3b8; font-weight: 700; }

        .helper-text { font-size: 0.78rem; color: #94a3b8; font-weight: 500; margin-top: 0.25rem; margin-left: 0.25rem; }

        .form-actions-sticky {
            position: sticky; bottom: 2rem;
            display: flex; justify-content: flex-end; gap: 1rem;
            padding: 1.25rem 2rem; background: white;
            border-radius: 1.5rem; border: 1px solid #e2e8f0;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            animation: slideUp 0.3s ease-out;
            z-index: 50;
        }

        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        .btn-primary { background: #2563eb; color: white; padding: 0.85rem 2rem; border-radius: 1rem; font-weight: 700; border: none; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; min-width: 160px; }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-1px); }
        .btn-primary:disabled { background: #94a3b8; cursor: not-allowed; transform: none; }
        .btn-secondary { background: #f1f5f9; color: #475569; padding: 0.85rem 2rem; border-radius: 1rem; font-weight: 700; border: none; cursor: pointer; }

        .alert-success {
            background: #ecfdf5; border: 1px solid #10b981; color: #047857;
            padding: 1rem 1.5rem; border-radius: 1rem; margin-bottom: 2rem;
            display: flex; align-items: center; gap: 0.75rem; font-weight: 600;
            animation: fadeIn 0.3s ease-out;
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

        .error-msg { color: #dc2626; font-size: 0.75rem; font-weight: 600; margin-top: 0.25rem; margin-left: 0.25rem; }
        .form-input.is-invalid { border-color: #dc2626; background-color: #fffafb; }

        /* Responsive Improvements */
        @media (max-width: 768px) {
            .header-section { flex-direction: column; align-items: flex-start; gap: 1.5rem; margin-bottom: 2rem; }
            .section-title { font-size: 1.5rem; }
            .form-grid, .form-grid-3 { grid-template-columns: 1fr; gap: 1.25rem; }
            .form-actions-sticky { left: 1rem; right: 1rem; bottom: 1rem; padding: 1rem; border-radius: 1.25rem; justify-content: space-between; }
            .btn-primary, .btn-secondary { padding: 0.75rem 1.5rem; font-size: 0.9rem; flex: 1; min-width: 0; }
            .btn-toggle { width: 100%; justify-content: center; }
        }
    </style>
</div>
