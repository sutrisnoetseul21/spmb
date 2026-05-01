<div class="filament-form-wrapper">
    <form wire:submit="save">
        {{ $this->form }}

        @if(auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah']))
            <div class="form-actions-bar">
                @if($isEditing)
                    <button type="button" wire:click="toggleEdit" class="btn-secondary">
                        Batal
                    </button>
                    <button type="submit" class="btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        Simpan Perubahan
                    </button>
                @else
                    <button type="button" wire:click="toggleEdit" class="btn-edit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Ubah Data Sekolah
                    </button>
                @endif
            </div>
        @else
            <div class="readonly-badge">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                Hanya Lihat (Mode Read-Only)
            </div>
        @endif
    </form>

    <style>
        .form-actions-bar {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
        }

        .btn-primary, .btn-edit, .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.8rem 1.8rem;
            border-radius: 1rem;
            font-weight: 800;
            font-size: 0.95rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            box-shadow: 0 20px 25px -5px rgba(37, 99, 235, 0.25);
        }

        .btn-edit {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            box-shadow: 0 20px 25px -5px rgba(37, 99, 235, 0.25);
        }

        .btn-secondary {
            background: #ffffff;
            color: #475569;
            border: 1px solid #e2e8f0;
            margin-right: 0.75rem;
        }

        .btn-primary:hover, .btn-edit:hover {
            transform: translateY(-2px);
        }

        .btn-secondary:hover {
            background: #f8fafc;
            color: #1e293b;
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .readonly-badge {
            margin-top: 2rem;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: #f1f5f9;
            color: #64748b;
            padding: 0.6rem 1.2rem;
            border-radius: 0.8rem;
            font-weight: 700;
            font-size: 0.85rem;
            border: 1px solid #e2e8f0;
        }

        /* Override Section Header */
        .fi-section {
            border-radius: 1.5rem !important;
            border: 1.5px solid #e2e8f0 !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05) !important;
            overflow: hidden;
            background: #ffffff !important;
            margin-bottom: 2rem !important;
        }

        .fi-section-header {
            background: #f8fafc !important;
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 1.25rem 1.5rem !important;
        }

        .fi-section-header-title {
            color: #0f172a !important;
            font-weight: 800 !important;
            font-size: 1.1rem !important;
        }

        .fi-section-content {
            padding: 1.5rem !important;
        }
    </style>
</div>
