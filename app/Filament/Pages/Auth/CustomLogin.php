<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Login;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use App\Traits\HasMathCaptcha;
use App\Traits\HasCloudflareTurnstile;
use Illuminate\Validation\ValidationException;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;

class CustomLogin extends Login
{
    use HasMathCaptcha, HasCloudflareTurnstile;

    public $math_question;

    public function mount(): void
    {
        parent::mount();
        
        if (!session()->has('math_captcha_answer')) {
            $this->math_question = $this->generateMathCaptcha();
        } else {
            // Retrieve existing question if possible, or just generate new
            $this->math_question = $this->generateMathCaptcha();
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getRememberFormComponent(),
                TextInput::make('captcha')
                    ->label(fn() => "Keamanan: " . ($this->math_question ?? 'Hitung hasil'))
                    ->required()
                    ->numeric()
                    ->placeholder('Hasil hitungan...')
                    ->autocomplete(false)
                    ->extraAttributes(['style' => 'font-weight: bold; color: #1e293b;']),
                \Filament\Forms\Components\ViewField::make('turnstile')
                    ->view('filament.components.turnstile')
                    ->visible(fn() => config('services.cloudflare.site_key') !== null),
            ])
            ->statePath('data');
    }

    public function authenticate(): ?LoginResponse
    {
        $data = $this->form->getState();

        if (config('services.cloudflare.site_key') && !$this->verifyTurnstile($data['cf-turnstile-response'] ?? null)) {
            throw ValidationException::withMessages([
                'data.captcha' => 'Verifikasi keamanan gagal. Silakan muat ulang halaman.',
            ]);
        }

        if (!$this->verifyMathCaptcha($data['captcha'])) {
            $this->math_question = $this->generateMathCaptcha();
            
            throw ValidationException::withMessages([
                'data.captcha' => 'Jawaban salah. Silakan hitung kembali.',
            ]);
        }

        return parent::authenticate();
    }

    protected function getCredentialsFromFormData(array $data): array
    {
        return [
            'email' => $data['email'],
            'password' => $data['password'],
        ];
    }
}
