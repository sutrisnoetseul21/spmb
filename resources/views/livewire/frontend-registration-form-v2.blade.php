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
            background: linear-gradient(135deg, rgba(240, 253, 250, 0.98) 0%, rgba(220, 252, 231, 0.98) 100%);
            color: #166534;
            padding: 1rem 1.15rem;
            border-radius: 1.1rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            border: 1.5px solid rgba(134, 239, 172, 0.95);
            box-shadow: 0 24px 36px -28px rgba(22, 101, 52, 0.48);
        }

        .wizard-submit-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.85rem 2rem;
            background: linear-gradient(135deg, #2563eb 0%, #14b8a6 100%);
            color: white;
            font-weight: 800;
            font-size: 0.95rem;
            border: none;
            border-radius: 0.95rem;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: 'Plus Jakarta Sans', sans-serif;
            box-shadow: 0 22px 34px -22px rgba(20, 184, 166, 0.72);
        }

        .wizard-submit-btn:hover {
            transform: translateY(-1px);
            filter: brightness(1.03);
            box-shadow: 0 24px 38px -22px rgba(20, 184, 166, 0.8);
        }

        .wizard-submit-btn[disabled] {
            opacity: 0.7;
            cursor: wait;
            transform: none;
        }

        /* Customize Next and Back Buttons specifically inside Wizard footer */
        .fi-fo-wizard > div.flex.items-center.justify-between > span > button.fi-btn {
            padding: 0.75rem 2.5rem !important;
            border-radius: 0.8rem !important;
            height: auto !important;
            transition: all 0.2s ease !important;
            border: none !important; /* Remove default border to let gradient shine */
        }
        
        /* BACK Button (Gray by default in Filament) */
        .fi-fo-wizard > div.flex.items-center.justify-between > span > button.fi-btn.fi-btn-color-gray {
            background: linear-gradient(135deg, #64748b 0%, #475569 100%) !important;
            color: white !important;
            box-shadow: 0 10px 15px -3px rgba(71, 85, 105, 0.3) !important;
        }

        /* NEXT Button (Primary by default in Filament) */
        .fi-fo-wizard > div.flex.items-center.justify-between > span > button.fi-btn.fi-btn-color-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
            color: white !important;
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.4) !important;
        }
        
        .fi-fo-wizard > div.flex.items-center.justify-between > span > button.fi-btn .fi-btn-label {
            font-size: 1.05rem !important;
            font-weight: 700 !important;
            color: white !important;
        }

        .fi-fo-wizard > div.flex.items-center.justify-between > span > button.fi-btn:hover {
            transform: translateY(-2px) !important;
            filter: brightness(1.1) !important;
        }

        /* Make sure the icons inside the buttons scale well */
        .fi-fo-wizard > div.flex.items-center.justify-between > span > button.fi-btn svg {
            width: 1.25rem !important;
            height: 1.25rem !important;
            color: white !important;
        }
    </style>
</div>
