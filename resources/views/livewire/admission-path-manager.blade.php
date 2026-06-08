<div class="paths-container">
    <div class="paths-header">
        <div class="header-info">
            <h2 class="title">Jalur Pendaftaran Aktif</h2>
            <p class="subtitle">Kelola kuota dan kriteria seleksi untuk tahun pelajaran {{ $activeYear?->nama }}</p>
        </div>
        @if(auth()->user()->hasRole('superadmin'))
            <button wire:click="createPath" class="btn-add">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Jalur
            </button>
        @endif
    </div>

    <!-- Summary Stats Grid -->
    <div class="summary-stats-grid">
        <div class="summary-card">
            <div class="summary-icon icon-blue">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6.75h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.75m-.75 3h.75m-.75 3h.75" /></svg>
            </div>
            <div class="summary-meta">
                <span class="summary-label">Total Daya Tampung</span>
                <span class="summary-value">{{ $totalCapacity }} Siswa</span>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon icon-purple">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
            </div>
            <div class="summary-meta">
                <span class="summary-label">Kuota Terisi</span>
                <span class="summary-value">{{ $totalAllocated }} Siswa</span>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-icon {{ $remainingCapacity < 0 ? 'icon-danger' : 'icon-green' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>
            </div>
            <div class="summary-meta">
                <span class="summary-label">Sisa Kapasitas</span>
                <span class="summary-value {{ $remainingCapacity < 0 ? 'text-danger' : '' }}">{{ $remainingCapacity }} Siswa</span>
            </div>
        </div>
    </div>

    <div class="paths-grid">
        @foreach($paths as $path)
            <div class="path-card {{ $path->status ? 'status-active' : 'status-inactive' }}">
                <div class="path-badge {{ $path->dasar_seleksi === 'nilai' ? 'badge-blue' : 'badge-amber' }}">
                    {{ $path->dasar_seleksi === 'nilai' ? 'Prestasi' : 'Jarak' }}
                </div>
                
                <h3 class="path-name">{{ $path->nama }}</h3>
                
                <div class="path-stats">
                    <div class="stat-item">
                        <span class="stat-label">Daya Tampung</span>
                        <span class="stat-value">{{ $path->kuota }} Siswa</span>
                    </div>
                    @if($path->kuota_persen)
                    <div class="stat-item">
                        <span class="stat-label">Target Kuota</span>
                        <span class="stat-value">{{ $path->kuota_persen }}%</span>
                    </div>
                    @endif
                </div>

                <div class="path-footer">
                    <div class="status-indicator">
                        <span class="dot"></span>
                        {{ $path->status ? 'Aktif' : 'Non-Aktif' }}
                    </div>
                    
                    @if(auth()->user()->hasRole('superadmin'))
                        <div class="path-actions">
                            <button wire:click="editPath({{ $path->id }})" class="btn-icon btn-edit" title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </button>
                            <button wire:click="deletePath({{ $path->id }})" wire:confirm="Hapus jalur ini?" class="btn-icon btn-delete" title="Hapus">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Modal Form (Pure HTML/CSS) -->
    @if($isEditing)
        <div class="modal-backdrop" wire:click="closeForm"></div>
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">{{ $pathId ? 'Edit Jalur' : 'Tambah Jalur Baru' }}</h2>
                <button wire:click="closeForm" class="btn-close">&times;</button>
            </div>
            
            <form wire:submit.prevent="save" class="custom-form">
                @error('quota_limit')
                    <div class="error-alert">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="20" height="20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        {{ $message }}
                    </div>
                @enderror

                <div class="form-group">
                    <label>Nama Jalur</label>
                    <input type="text" wire:model="nama" placeholder="Contoh: Jalur Domisili" class="form-input @error('nama') is-invalid @enderror">
                    @error('nama') <span class="input-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Dasar Seleksi</label>
                        <select wire:model="dasar_seleksi" class="form-input">
                            <option value="nilai">Total Nilai (Prestasi)</option>
                            <option value="jarak">Jarak ke Sekolah</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Daya Tampung (Siswa)</label>
                        <input type="number" wire:model="kuota" class="form-input @error('kuota') is-invalid @enderror">
                        @error('kuota') <span class="input-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Target (%)</label>
                        <input type="number" wire:model="kuota_persen" readonly class="form-input" style="background-color: #e2e8f0; color: #64748b; cursor: not-allowed; outline: none;">
                    </div>
                    <div class="form-group" style="display: flex; align-items: center; gap: 1rem; padding-top: 2rem;">
                        <label style="margin-bottom: 0;">Status Aktif</label>
                        <input type="checkbox" wire:model="status" style="width: 20px; height: 20px;">
                    </div>
                </div>
                
                <div class="modal-actions">
                    <button type="button" wire:click="closeForm" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    @endif

    <style>
        .paths-container { position: relative; }
        
        .paths-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .header-info .title { font-size: 1.5rem; font-weight: 800; color: #0f172a; margin-bottom: 0.25rem; }
        .header-info .subtitle { font-size: 0.95rem; color: #64748b; font-weight: 500; }

        .summary-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .summary-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.25rem;
            padding: 1.25rem;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .summary-icon svg { width: 24px; height: 24px; }

        .icon-blue { background: #eff6ff; color: #2563eb; }
        .icon-purple { background: #f5f3ff; color: #7c3aed; }
        .icon-green { background: #ecfdf5; color: #10b981; }
        .icon-danger { background: #fef2f2; color: #dc2626; }

        .summary-meta { display: flex; flex-direction: column; }
        .summary-label { font-size: 0.75rem; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.025em; }
        .summary-value { font-size: 1.15rem; font-weight: 800; color: #0f172a; }
        .text-danger { color: #dc2626 !important; }

        .btn-add {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.25rem;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border: none;
            border-radius: 1rem;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.2);
            transition: all 0.2s;
        }

        .btn-add:hover { transform: translateY(-2px); box-shadow: 0 15px 20px -5px rgba(37, 99, 235, 0.3); }

        .paths-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .path-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.5rem;
            padding: 1.5rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .path-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
            border-color: #2563eb;
        }

        .path-badge {
            display: inline-block;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 1rem;
        }

        .badge-blue { background: #eff6ff; color: #2563eb; }
        .badge-amber { background: #fffbeb; color: #d97706; }

        .path-name { font-size: 1.25rem; font-weight: 800; color: #1e293b; margin-bottom: 1.25rem; }

        .path-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 1rem;
        }

        .stat-item { display: flex; flex-direction: column; gap: 0.25rem; }
        .stat-label { font-size: 0.75rem; color: #64748b; font-weight: 600; text-transform: uppercase; }
        .stat-value { font-size: 1rem; font-weight: 800; color: #0f172a; }

        .path-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid #f1f5f9;
        }

        .status-indicator {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            font-weight: 700;
            color: #64748b;
        }

        .status-indicator .dot { width: 8px; height: 8px; border-radius: 50%; }
        .status-active .status-indicator .dot { background: #10b981; box-shadow: 0 0 8px #10b981; }
        .status-inactive .status-indicator .dot { background: #cbd5e1; }
        .status-active .status-indicator { color: #059669; }

        .path-actions { display: flex; gap: 0.5rem; }
        .btn-icon {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.6rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-edit { background: #eff6ff; color: #2563eb; }
        .btn-delete { background: #fef2f2; color: #dc2626; }
        .btn-edit:hover { background: #2563eb; color: white; }
        .btn-delete:hover { background: #dc2626; color: white; }

        /* Modal Styles */
        .modal-backdrop {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(4px);
            z-index: 1000;
        }

        .modal-content {
            position: fixed;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: min(500px, calc(100% - 2rem));
            background: white;
            border-radius: 1.5rem;
            padding: 2rem;
            z-index: 1001;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .modal-title { font-size: 1.25rem; font-weight: 800; color: #0f172a; }
        .btn-close { border: none; background: none; font-size: 1.5rem; cursor: pointer; color: #64748b; }

        /* Custom Form Styles (No Filament) */
        .custom-form { display: flex; flex-direction: column; gap: 1.25rem; }
        .form-group { display: flex; flex-direction: column; gap: 0.5rem; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .form-group label { font-size: 0.85rem; font-weight: 700; color: #475569; }
        .form-input {
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            font-family: inherit;
            font-size: 0.95rem;
            transition: all 0.2s;
        }
        .form-input:focus { outline: none; border-color: #2563eb; background: white; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        .form-input.is-invalid { border-color: #dc2626; background: #fff1f2; }
        .input-error { font-size: 0.75rem; color: #dc2626; font-weight: 600; }

        .error-alert {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: #fef2f2;
            border: 1px solid #fee2e2;
            color: #dc2626;
            padding: 1rem;
            border-radius: 0.8rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            font-weight: 700;
        }
        .error-alert svg { flex-shrink: 0; }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 1rem;
            padding-top: 1.5rem;
            border-top: 1px solid #f1f5f9;
        }

        .btn-primary, .btn-secondary {
            padding: 0.75rem 1.5rem;
            border-radius: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }

        .btn-primary { background: #2563eb; color: white; box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2); }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-1px); }
        .btn-secondary { background: #f1f5f9; color: #475569; }
        .btn-secondary:hover { background: #e2e8f0; }
    </style>
</div>
