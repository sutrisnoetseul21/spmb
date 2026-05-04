<x-filament-panels::page>
    <div style="padding-top: 1rem; padding-bottom: 1rem;" class="flex flex-col items-center justify-center px-8 bg-white rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 mb-6">
        <x-heroicon-o-document-minus style="width: 48px; height: 48px;" class="text-gray-400 mb-6"/>
        <h2 class="text-xl font-bold tracking-tight text-gray-950 dark:text-white sm:text-2xl mb-3">
            Pencabutan Berkas Pendaftaran
        </h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 text-center max-w-md mb-8">
            Gunakan fitur ini jika ada calon peserta didik yang mengundurkan diri atau mencabut berkas pendaftarannya. Klik tombol di bawah ini untuk mencari siswa dan memproses pencabutan berkas.
        </p>
        
        <div class="mt-2 mb-4">
            <x-filament::button
                color="danger"
                icon="heroicon-o-minus-circle"
                size="lg"
                wire:click="mountAction('cabutBerkas')"
            >
                Cabut Berkas Siswa
            </x-filament::button>
        </div>
    </div>

    {{ $this->table }}
    <x-filament-actions::modals />
</x-filament-panels::page>
