<x-filament-panels::page>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- 1. Bukti Pendaftaran -->
        <div class="flex flex-col items-center justify-center p-6 bg-white rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 text-center">
            <div class="p-3 bg-info-50 dark:bg-info-400/10 rounded-full mb-4">
                <x-heroicon-o-user-circle class="w-8 h-8 text-info-600 dark:text-info-400"/>
            </div>
            <h3 class="text-base font-bold text-gray-950 dark:text-white mb-2">Bukti Pendaftaran</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400" style="margin-bottom: 20px;">Cetak formulir bukti registrasi untuk siswa sebagai tanda terima resmi.</p>
            <x-filament::button
                color="info"
                icon="heroicon-o-user-circle"
                size="lg"
                wire:click="mountAction('cetakPendaftaran')"
            >
                Cetak Bukti Daftar
            </x-filament::button>
        </div>

        <!-- 2. Laporan Harian -->
        <div class="flex flex-col items-center justify-center p-6 bg-white rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 text-center">
            <div class="p-3 bg-success-50 dark:bg-success-400/10 rounded-full mb-4">
                <x-heroicon-o-calendar class="w-8 h-8 text-success-600 dark:text-success-400"/>
            </div>
            <h3 class="text-base font-bold text-gray-950 dark:text-white mb-2">Laporan Harian</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400" style="margin-bottom: 20px;">Cetak rekapitulasi jumlah pendaftar pada tanggal tertentu.</p>
            <x-filament::button
                color="success"
                icon="heroicon-o-calendar"
                size="lg"
                wire:click="mountAction('cetakLaporanHarian')"
            >
                Cetak Laporan Harian
            </x-filament::button>
        </div>

        <!-- 3. Rekapitulasi Total -->
        <div class="flex flex-col items-center justify-center p-6 bg-white rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 text-center">
            <div class="p-3 bg-warning-50 dark:bg-warning-400/10 rounded-full mb-4">
                <x-heroicon-o-document-chart-bar class="w-8 h-8 text-warning-600 dark:text-warning-400"/>
            </div>
            <h3 class="text-base font-bold text-gray-950 dark:text-white mb-2">Rekapitulasi Total</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400" style="margin-bottom: 20px;">Cetak akumulasi seluruh data pendaftaran per sekolah.</p>
            <x-filament::button
                color="warning"
                icon="heroicon-o-document-chart-bar"
                size="lg"
                wire:click="mountAction('cetakRekapitulasi')"
            >
                Cetak Rekap Total
            </x-filament::button>
        </div>

        <!-- 4. Hasil Pengumuman -->
        <div class="flex flex-col items-center justify-center p-6 bg-white rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 text-center">
            <div class="p-3 bg-danger-50 dark:bg-danger-400/10 rounded-full mb-4">
                <x-heroicon-o-megaphone class="w-8 h-8 text-danger-600 dark:text-danger-400"/>
            </div>
            <h3 class="text-base font-bold text-gray-950 dark:text-white mb-2">Hasil Pengumuman</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400" style="margin-bottom: 20px;">Cetak daftar siswa yang dinyatakan diterima hasil seleksi.</p>
            <x-filament::button
                color="danger"
                icon="heroicon-o-megaphone"
                size="lg"
                wire:click="mountAction('cetakPengumuman')"
            >
                Cetak Pengumuman
            </x-filament::button>
        </div>
    </div>

    <x-filament-actions::modals />
</x-filament-panels::page>
