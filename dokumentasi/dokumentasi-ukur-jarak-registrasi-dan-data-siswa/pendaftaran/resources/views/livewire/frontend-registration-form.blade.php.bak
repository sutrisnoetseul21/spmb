<div>
    @if (session()->has('success'))
        <div class="registration-success">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit="create" class="registration-form">
        {{ $this->form }}

        <div class="registration-submit-bar">
            <div class="registration-submit-copy">
                <strong>Periksa kembali sebelum simpan.</strong>
                <span>Gunakan tombol simpan setelah semua section utama selesai diisi.</span>
            </div>
            <button type="submit" wire:loading.attr="disabled" wire:target="create" class="registration-submit-btn">
                <svg wire:loading.remove wire:target="create" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                <svg wire:loading wire:target="create" style="animation: spin 1s linear infinite;" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
                <span wire:loading.remove wire:target="create">Simpan Pendaftar</span>
                <span wire:loading wire:target="create">Menyimpan...</span>
            </button>
        </div>
    </form>

    <style>
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

        .registration-success {
            background: linear-gradient(135deg, rgba(236, 253, 245, 0.96) 0%, rgba(209, 250, 229, 0.95) 100%);
            color: #166534;
            padding: 1rem 1.15rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            border: 1px solid rgba(134, 239, 172, 0.95);
            box-shadow: 0 20px 30px -26px rgba(22, 101, 52, 0.45);
        }

        .registration-form {
            display: grid;
            gap: 1.5rem;
        }

        .registration-submit-bar {
            margin-top: 0.25rem;
            padding: 1.25rem 1.25rem 0;
            border-top: 1px solid rgba(226, 232, 240, 0.9);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            background: linear-gradient(180deg, rgba(248, 250, 252, 0.75), rgba(255,255,255,0));
            border-radius: 1rem;
        }

        .registration-submit-copy {
            display: grid;
            gap: 0.25rem;
            color: #475569;
            font-size: 0.88rem;
        }

        .registration-submit-copy strong {
            color: #0f172a;
            font-size: 0.95rem;
        }

        .registration-submit-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.95rem 1.65rem;
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            color: white;
            font-weight: 800;
            font-size: 0.92rem;
            border: none;
            border-radius: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 20px 34px -22px rgba(37, 99, 235, 0.85);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .registration-submit-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 22px 38px -20px rgba(37, 99, 235, 0.95);
        }

        .registration-submit-btn[disabled] {
            opacity: 0.7;
            cursor: wait;
            transform: none;
        }

        @media (max-width: 768px) {
            .registration-submit-bar {
                flex-direction: column;
                align-items: stretch;
                padding: 1rem 0 0;
                background: transparent;
                border-radius: 0;
            }

            .registration-submit-btn {
                justify-content: center;
                width: 100%;
            }
        }
    </style>
</div>
