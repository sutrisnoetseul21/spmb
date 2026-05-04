<?php

namespace App\Livewire\Panitia;

use App\Models\AppSetting;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class PengaturanAplikasi extends Component
{
    use WithFileUploads;

    public $activeTab = 'umum';
    
    // Tab: Umum
    public $site_name;
    public $site_logo;
    public $current_logo;

    // Tab: Tampilan Home
    public $home_marquee_text;
    public $home_hero_btn1_text;
    public $home_hero_btn1_link;
    public $home_hero_btn2_text;
    public $home_hero_btn2_link;
    public $home_hero_slides = [];
    public $temp_slide_images = []; // Temporary uploads for slides

    public function mount()
    {
        // Load Umum
        $this->site_name = get_setting('site_name', 'SPMB');
        $this->current_logo = get_setting('site_logo');

        // Load Home
        $this->home_marquee_text = get_setting('home_marquee_text', 'Pendaftaran Calon Peserta Didik Baru telah dibuka. Silakan lengkapi berkas Anda sesuai jadwal yang telah ditentukan.');
        $this->home_hero_btn1_text = get_setting('home_hero_btn1_text', 'Informasi');
        $this->home_hero_btn1_link = get_setting('home_hero_btn1_link', '/informasi');
        $this->home_hero_btn2_text = get_setting('home_hero_btn2_text', 'Kuota Pendaftaran');
        $this->home_hero_btn2_link = get_setting('home_hero_btn2_link', '/kuota-pendaftaran');
        
        $slidesJson = get_setting('home_hero_slides');
        $decodedSlides = json_decode($slidesJson, true);
        $this->home_hero_slides = is_array($decodedSlides) ? $decodedSlides : [
            [
                'image' => '',
                'welcome_text' => 'Selamat Datang',
                'main_title' => 'Sistem Penerimaan Murid Baru (SPMB)',
                'subtitle' => 'Tahun 2026',
                'school_name' => $this->site_name
            ]
        ];
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function saveUmum()
    {
        $this->validate([
            'site_name' => 'required|min:3',
            'site_logo' => 'nullable|image|max:2048',
        ]);

        AppSetting::updateOrCreate(['key' => 'site_name'], ['value' => $this->site_name, 'type' => 'string']);

        if ($this->site_logo) {
            $path = $this->site_logo->store('settings', 'public');
            AppSetting::updateOrCreate(['key' => 'site_logo'], ['value' => $path, 'type' => 'string']);
            $this->current_logo = $path;
            $this->site_logo = null;
        }

        Cache::flush();
        session()->flash('success', 'Pengaturan umum berhasil diperbarui.');
    }

    // --- HOME SETTINGS METHODS ---

    public function addSlide()
    {
        $this->home_hero_slides[] = [
            'image' => '',
            'welcome_text' => 'Selamat Datang',
            'main_title' => 'Judul Baru',
            'subtitle' => 'Sub Judul',
            'school_name' => $this->site_name
        ];
    }

    public function removeSlide($index)
    {
        unset($this->home_hero_slides[$index]);
        $this->home_hero_slides = array_values($this->home_hero_slides);
        unset($this->temp_slide_images[$index]);
    }

    public function saveHome()
    {
        $this->validate([
            'home_marquee_text' => 'required',
            'home_hero_btn1_text' => 'required',
            'home_hero_btn1_link' => 'required',
            'home_hero_btn2_text' => 'required',
            'home_hero_btn2_link' => 'required',
            'temp_slide_images.*' => 'nullable|image|max:3072', // 3MB per image
        ]);

        // Process slides and images
        $finalSlides = [];
        foreach ($this->home_hero_slides as $index => $slide) {
            $slideData = $slide;
            
            // Check if there is a new image uploaded for this slide
            if (isset($this->temp_slide_images[$index]) && $this->temp_slide_images[$index]) {
                $path = $this->temp_slide_images[$index]->store('settings/home', 'public');
                $slideData['image'] = $path;
            }
            
            $finalSlides[] = $slideData;
        }

        // Save all home settings
        AppSetting::updateOrCreate(['key' => 'home_marquee_text'], ['value' => $this->home_marquee_text, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'home_hero_btn1_text'], ['value' => $this->home_hero_btn1_text, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'home_hero_btn1_link'], ['value' => $this->home_hero_btn1_link, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'home_hero_btn2_text'], ['value' => $this->home_hero_btn2_text, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'home_hero_btn2_link'], ['value' => $this->home_hero_btn2_link, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'home_hero_slides'], ['value' => json_encode($finalSlides), 'type' => 'json']);

        $this->home_hero_slides = $finalSlides;
        $this->temp_slide_images = []; // Clear temporary uploads

        Cache::flush();
        session()->flash('success', 'Tampilan Home berhasil diperbarui.');
    }

    public function render()
    {
        return view('livewire.panitia.pengaturan-aplikasi');
    }
}
