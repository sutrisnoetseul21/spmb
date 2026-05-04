        /* =============================================
           WIZARD STEPPER + CLEAN WHITE FORM STYLING
           ============================================= */

        /* ── Tailwind JIT class polyfills for Filament grids ── */
        /* These classes are compiled inside Filament admin but NOT on frontend pages */

        .grid-cols-\[--cols-default\] {
            grid-template-columns: var(--cols-default) !important;
        }
        .col-\[--col-span-default\] {
            grid-column: var(--col-span-default) !important;
        }
        @media (min-width: 640px) {
            .sm\:grid-cols-\[--cols-sm\] { grid-template-columns: var(--cols-sm) !important; }
            .sm\:col-\[--col-span-sm\] { grid-column: var(--col-span-sm) !important; }
        }
        @media (min-width: 768px) {
            .md\:grid-cols-\[--cols-md\] { grid-template-columns: var(--cols-md) !important; }
            .md\:col-\[--col-span-md\] { grid-column: var(--col-span-md) !important; }
        }
        @media (min-width: 1024px) {
            .lg\:grid-cols-\[--cols-lg\] { grid-template-columns: var(--cols-lg) !important; }
            .lg\:col-\[--col-span-lg\] { grid-column: var(--col-span-lg) !important; }
        }
        @media (min-width: 1280px) {
            .xl\:grid-cols-\[--cols-xl\] { grid-template-columns: var(--cols-xl) !important; }
            .xl\:col-\[--col-span-xl\] { grid-column: var(--col-span-xl) !important; }
        }

        .fi-fo-component-ctn {
            display: grid !important;
            gap: 1.5rem !important;
            width: 100% !important;
        }

        /* ── WIZARD HEADER (Step Indicators) ── */
        .filament-form-wrapper .fi-fo-wizard {
            background: transparent !important;
            box-shadow: none !important;
            border: none !important;
            ring: none !important;
        }

        .filament-form-wrapper .fi-fo-wizard-header {
            background: linear-gradient(180deg, rgba(250, 252, 255, 0.98) 0%, #ffffff 100%) !important;
            border-radius: 1.35rem !important;
            border: 1.5px solid #d7e6f7 !important;
            box-shadow: 0 24px 48px -34px rgba(15, 23, 42, 0.34) !important;
            padding: 1.6rem 2rem !important;
            margin-bottom: 2rem !important;
            display: flex !important;
            justify-content: center !important;
            gap: 0 !important;
            overflow: visible !important;
        }

        .filament-form-wrapper .fi-fo-wizard-header-step {
            flex: 1 !important;
            display: flex !important;
            justify-content: center !important;
            position: relative !important;
        }

        /* Connecting line between steps */
        .filament-form-wrapper .fi-fo-wizard-header-step:not(:last-child)::after {
            content: '' !important;
            position: absolute !important;
            top: 24px !important;
            left: calc(50% + 28px) !important;
            right: calc(-50% + 28px) !important;
            height: 3px !important;
            background: linear-gradient(90deg, #d8e5f4 0%, #d8e5f4 100%) !important;
            z-index: 0 !important;
            border-radius: 999px !important;
        }

        .filament-form-wrapper .fi-fo-wizard-header-step.fi-completed:not(:last-child)::after {
            background: linear-gradient(90deg, #2563eb 0%, #14b8a6 100%) !important;
        }

        /* Hide Filament's default arrow separator */
        .filament-form-wrapper .fi-fo-wizard-header-step-separator {
            display: none !important;
        }

        .filament-form-wrapper .fi-fo-wizard-header-step-button {
            flex-direction: column !important;
            align-items: center !important;
            gap: 0.5rem !important;
            padding: 0 !important;
            position: relative !important;
            z-index: 1 !important;
            background: transparent !important;
        }

        /* Step circles */
        .filament-form-wrapper .fi-fo-wizard-header-step-icon-ctn {
            width: 3rem !important;
            height: 3rem !important;
            border-radius: 1rem !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: all 0.3s ease !important;
            background: #ffffff !important;
            border: 1.5px solid #d9e6f5 !important;
            box-shadow: 0 18px 28px -24px rgba(37, 99, 235, 0.22) !important;
        }

        /* Active step circle */
        .fi-fo-wizard-header-step.fi-active .fi-fo-wizard-header-step-icon-ctn {
            background: linear-gradient(135deg, #2563eb 0%, #14b8a6 100%) !important;
            border-color: transparent !important;
            box-shadow: 0 0 0 5px rgba(37, 99, 235, 0.12), 0 20px 34px -22px rgba(20, 184, 166, 0.65) !important;
        }

        .fi-fo-wizard-header-step.fi-active .fi-fo-wizard-header-step-icon-ctn svg,
        .fi-fo-wizard-header-step.fi-active .fi-fo-wizard-header-step-icon-ctn .fi-fo-wizard-header-step-indicator {
            color: #ffffff !important;
        }

        /* Completed step circle */
        .fi-fo-wizard-header-step.fi-completed .fi-fo-wizard-header-step-icon-ctn {
            background: linear-gradient(135deg, #2563eb 0%, #14b8a6 100%) !important;
            border-color: transparent !important;
        }

        /* Future step circle */
        .fi-fo-wizard-header-step:not(.fi-active):not(.fi-completed) .fi-fo-wizard-header-step-icon-ctn {
            border: 1.5px solid #d7e6f7 !important;
            background: #ffffff !important;
        }

        .fi-fo-wizard-header-step:not(.fi-active):not(.fi-completed) .fi-fo-wizard-header-step-icon-ctn svg {
            color: #9ca3af !important;
        }

        /* Step label */
        .filament-form-wrapper .fi-fo-wizard-header-step-label {
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.06em !important;
            text-align: center !important;
        }

        .fi-fo-wizard-header-step.fi-active .fi-fo-wizard-header-step-label {
            color: #0f5bd7 !important;
        }

        .fi-fo-wizard-header-step.fi-completed .fi-fo-wizard-header-step-label {
            color: #1f2937 !important;
        }

        .fi-fo-wizard-header-step:not(.fi-active):not(.fi-completed) .fi-fo-wizard-header-step-label {
            color: #9ca3af !important;
        }

        /* Step description */
        .filament-form-wrapper .fi-fo-wizard-header-step-description {
            font-size: 0.7rem !important;
            text-align: center !important;
            color: #9ca3af !important;
        }

        /* ── WIZARD CONTENT (Step body) ── */
        .filament-form-wrapper .fi-fo-wizard > div:not(ol):not([class*="flex"]):not(input) {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.995) 0%, rgba(251, 253, 255, 0.995) 100%) !important;
            border-radius: 1.4rem !important;
            border: 1.5px solid #d7e6f7 !important;
            box-shadow: 0 28px 56px -36px rgba(15, 23, 42, 0.32) !important;
            padding: 2rem !important;
            margin-bottom: 1.5rem !important;
        }

        /* ── WIZARD NAVIGATION BUTTONS ── */
        .filament-form-wrapper .fi-fo-wizard > .flex {
            margin-top: 0 !important;
            padding: 0 !important;
        }

        /* Previous button */
        .filament-form-wrapper .fi-fo-wizard .fi-btn[wire\\:loading\\.attr] ,
        .filament-form-wrapper .fi-fo-wizard > .flex > span:first-child .fi-btn {
            background: #ffffff !important;
            color: #334155 !important;
            border: 1.5px solid #d5e4f5 !important;
            border-radius: 0.95rem !important;
            padding: 0.78rem 1.5rem !important;
            font-weight: 700 !important;
            font-size: 0.92rem !important;
            box-shadow: 0 18px 32px -28px rgba(37, 99, 235, 0.28) !important;
        }

        /* Next button */
        .filament-form-wrapper .fi-fo-wizard > .flex > span:last-child .fi-btn,
        .filament-form-wrapper .fi-fo-wizard > .flex > span:nth-child(2) .fi-btn {
            background: linear-gradient(135deg, #2563eb 0%, #14b8a6 100%) !important;
            color: #ffffff !important;
            border: none !important;
            border-radius: 0.95rem !important;
            padding: 0.82rem 1.65rem !important;
            font-weight: 700 !important;
            font-size: 0.92rem !important;
            box-shadow: 0 22px 34px -22px rgba(20, 184, 166, 0.75) !important;
        }

        .filament-form-wrapper .fi-fo-wizard > .flex > span:last-child .fi-btn:hover,
        .filament-form-wrapper .fi-fo-wizard > .flex > span:nth-child(2) .fi-btn:hover {
            filter: brightness(1.04) !important;
        }

        /* ── INPUT FIELDS — Solid white modern cards ── */
        .filament-form-wrapper .fi-input-wrp,
        .filament-form-wrapper .fi-select-wrp,
        .filament-form-wrapper .fi-textarea-wrp {
            border-radius: 1rem !important;
            border: 1.5px solid #d7e6f7 !important;
            background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%) !important;
            transition: all 0.2s ease !important;
            box-shadow: 0 16px 28px -28px rgba(37, 99, 235, 0.28) !important;
            overflow: visible !important;
            padding-inline: 0.55rem !important;
        }

        .filament-form-wrapper .fi-input-wrp:focus-within,
        .filament-form-wrapper .fi-select-wrp:focus-within,
        .filament-form-wrapper .fi-textarea-wrp:focus-within {
            border-color: #7cb7ff !important;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1), 0 20px 32px -26px rgba(20, 184, 166, 0.44) !important;
        }

        .filament-form-wrapper input.fi-input,
        .filament-form-wrapper select.fi-select-input,
        .filament-form-wrapper textarea.fi-textarea {
            border: none !important;
            border-radius: 0.85rem !important;
            font-size: 0.95rem !important;
            padding: 0.9rem 0.45rem !important;
            color: #1f2937 !important;
            background: transparent !important;
            outline: none !important;
            box-shadow: none !important;
            width: 100% !important;
            font-weight: 600 !important;
        }

        .filament-form-wrapper select.fi-select-input option {
            background-color: #ffffff !important;
            color: #1f2937 !important;
        }

        .filament-form-wrapper select.fi-select-input option {
            background-color: #ffffff !important;
            color: #1f2937 !important;
        }

        .filament-form-wrapper select.fi-select-input {
            background-image: linear-gradient(45deg, transparent 50%, #0f5bd7 50%), linear-gradient(135deg, #0f5bd7 50%, transparent 50%) !important;
            background-position: calc(100% - 1.15rem) calc(50% - 0.18rem), calc(100% - 0.8rem) calc(50% - 0.18rem) !important;
            background-size: 0.48rem 0.48rem, 0.48rem 0.48rem !important;
            background-repeat: no-repeat !important;
            padding-right: 2.25rem !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices {
            margin-bottom: 0 !important;
            position: relative !important;
            border-radius: 1rem !important;
            background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%) !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices__inner {
            min-height: 3.35rem !important;
            border: none !important;
            background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%) !important;
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%232563eb' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m5.75 7.75 4.25 4.25 4.25-4.25'/%3E%3C/svg%3E") !important;
            background-position: right 0.85rem center !important;
            background-size: 1rem 1rem !important;
            background-repeat: no-repeat !important;
            border-radius: 0.9rem !important;
            padding: 0.3rem 2.5rem 0.3rem 0.2rem !important;
            box-shadow: none !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices__list--single {
            padding: 0 !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices__list--single .choices__item,
        .filament-form-wrapper .fi-select-wrp .choices__placeholder {
            color: #1e293b !important;
            font-weight: 700 !important;
            padding: 0.72rem 0.45rem !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices__input,
        .filament-form-wrapper .fi-select-wrp .choices__input--cloned {
            color: #1e293b !important;
            font-weight: 700 !important;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices__input--cloned {
            min-height: 2.2rem !important;
            padding: 0.72rem 0.45rem !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices__input--cloned::placeholder,
        .filament-form-wrapper .fi-select-wrp .choices__input::placeholder {
            color: #94a3b8 !important;
            font-weight: 600 !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices.is-focused .choices__inner,
        .filament-form-wrapper .fi-select-wrp .choices.is-open .choices__inner {
            border-radius: 1rem !important;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1), 0 18px 30px -24px rgba(20, 184, 166, 0.42) !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices__placeholder {
            color: #94a3b8 !important;
            font-weight: 600 !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices.is-open .choices__inner {
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2314b8a6' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m5.75 12.25 4.25-4.25 4.25 4.25'/%3E%3C/svg%3E") !important;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.08) !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices__list--dropdown,
        .filament-form-wrapper .fi-select-wrp .choices__list[aria-expanded] {
            margin-top: 0.75rem !important;
            border: 1.5px solid #cfe0ff !important;
            border-radius: 1rem !important;
            background: linear-gradient(180deg, #ffffff 0%, #f7fbff 100%) !important;
            box-shadow: 0 28px 46px -30px rgba(37, 99, 235, 0.4) !important;
            overflow: hidden !important;
        }

        .filament-form-wrapper .fi-select-wrp .is-active.choices__list--dropdown,
        .filament-form-wrapper .fi-select-wrp .is-active.choices__list[aria-expanded] {
            display: block !important;
            padding: 0.4rem !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices__list--dropdown .choices__input {
            margin: 0.7rem !important;
            width: calc(100% - 1.4rem) !important;
            border-radius: 0.85rem !important;
            border: 1.5px solid #d7e6f7 !important;
            background: #ffffff !important;
            padding: 0.8rem 0.95rem !important;
            font-weight: 600 !important;
            box-shadow: 0 12px 24px -22px rgba(37, 99, 235, 0.25) !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices__list--dropdown .choices__input:focus,
        .filament-form-wrapper .fi-select-wrp .choices__list--dropdown .choices__input:focus-visible {
            outline: none !important;
            border-color: #93c5fd !important;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1), 0 16px 28px -24px rgba(20, 184, 166, 0.36) !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices__list--dropdown .choices__list {
            max-height: 17rem !important;
            padding: 0.35rem !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices__item--choice {
            border-radius: 0.9rem !important;
            padding: 0.85rem 0.95rem !important;
            color: #1e293b !important;
            font-weight: 700 !important;
            margin-bottom: 0.2rem !important;
            border: 1px solid transparent !important;
            transition: all 0.18s ease !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices__item--choice.choices__item--selectable.is-highlighted {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.1) 0%, rgba(20, 184, 166, 0.12) 100%) !important;
            color: #0f4ab8 !important;
            border-color: #cfe0ff !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices__item--choice.is-selected {
            background: linear-gradient(135deg, #2563eb 0%, #14b8a6 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 18px 28px -22px rgba(20, 184, 166, 0.62) !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices__button {
            right: 2.3rem !important;
            top: calc(50% - 0.5rem) !important;
            width: 1rem !important;
            height: 1rem !important;
            padding: 0 !important;
            border-radius: 999px !important;
            opacity: 1 !important;
            background-color: #dbeafe !important;
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none'%3E%3Cpath d='M6 6l8 8M14 6l-8 8' stroke='%231d4ed8' stroke-width='2' stroke-linecap='round'/%3E%3C/svg%3E") !important;
            background-size: 0.75rem 0.75rem !important;
            background-position: center !important;
            box-shadow: 0 10px 18px -14px rgba(37, 99, 235, 0.8) !important;
        }

        .filament-form-wrapper .fi-select-wrp .choices__button:hover,
        .filament-form-wrapper .fi-select-wrp .choices__button:focus-visible {
            background-color: #bfdbfe !important;
            opacity: 1 !important;
        }

        .filament-form-wrapper input.fi-input::placeholder,
        .filament-form-wrapper textarea.fi-textarea::placeholder {
            color: #c0c5cc !important;
            font-weight: 400 !important;
        }

        /* ── LABELS — Uppercase like reference ── */
        .filament-form-wrapper .fi-fo-field-wrp-label label,
        .filament-form-wrapper .fi-fo-field-wrp-label span {
            font-weight: 700 !important;
            font-size: 0.77rem !important;
            color: #48627d !important;
            text-transform: uppercase !important;
            letter-spacing: 0.06em !important;
            margin-bottom: 0.42rem !important;
            display: inline-block;
        }

        /* Helper text */
        .filament-form-wrapper .fi-fo-field-wrp-helper-text {
            font-size: 0.75rem !important;
            color: #9ca3af !important;
            margin-top: 0.35rem !important;
        }

        /* ── FIELDSETS ── */
        .filament-form-wrapper .fi-fo-fieldset {
            border-radius: 1.1rem !important;
            border: 1.5px solid #dce8f6 !important;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%) !important;
            padding: 1.5rem !important;
            margin-top: 0.5rem !important;
            box-shadow: 0 20px 34px -30px rgba(37, 99, 235, 0.28) !important;
        }

        .filament-form-wrapper .fi-fo-fieldset > legend {
            font-weight: 700 !important;
            font-size: 0.85rem !important;
            color: #374151 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.04em !important;
            padding: 0 0.5rem !important;
            background: transparent !important;
        }
