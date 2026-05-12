<div>
    @if (session()->has('success'))
        <div class="registration-success">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit="create">
        {{ $this->form }}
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

        .wizard-submit-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 2rem;
            background: #0d9488;
            color: white;
            font-weight: 700;
            font-size: 0.95rem;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .wizard-submit-btn:hover {
            background: #0f766e;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px -8px rgba(13, 148, 136, 0.5);
        }

        .wizard-submit-btn[disabled] {
            opacity: 0.7;
            cursor: wait;
            transform: none;
        }
    </style>
</div>
