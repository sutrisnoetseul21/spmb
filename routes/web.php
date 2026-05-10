<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ParticipantsExport;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
*/

Route::get('/', function () {
    return view('welcomev3');
})->name('home');

Route::get('/informasi', function () {
    return view('informasi');
})->name('informasi');

Route::get('/kuota-pendaftaran', function () {
    return view('kuota-pendaftaran');
})->name('kuota-pendaftaran');

Route::get('/pendaftaran', function () {
    return view('pendaftaranv3');
})->name('pendaftaran');

Route::get('/cek-status', function () {
    return view('cek-status');
})->name('cek-status');

Route::middleware([
    'auth',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->hasRole('superadmin')) {
            return view('dashboard');
        } elseif (auth()->user()->hasRole('admin_sekolah')) {
            return view('dashboard');
        } elseif (auth()->user()->hasRole('panitia')) {
            return view('dashboard');
        } elseif (auth()->user()->hasRole('input_peserta')) {
            return view('dashboard');
        }
        return view('dashboard-user');
    })->name('dashboard');

    Route::middleware(['role:superadmin|admin_sekolah|panitia|input_peserta'])->group(function () {
        Route::get('/registrasi', function () {
            return view('registrasi');
        })->name('registrasi');

        Route::get('/daftar-peserta', function () {
            return view('daftar-peserta');
        })->name('daftar-peserta');

        Route::get('/pindah-jalur', function () {
            return view('pindah-jalur');
        })->name('pindah-jalur');

        Route::get('/cabut-berkas', function () {
            return view('cabut-berkas');
        })->name('cabut-berkas');

        Route::get('/berkas-siswa', function () {
            return view('berkas-siswa');
        })->name('berkas-siswa');

        Route::get('/verifikasi', function () {
            return view('verifikasi');
        })->name('verifikasi');

        Route::get('/ukur-jarak', function () {
            return view('ukur-jarak');
        })->name('ukur-jarak');

        Route::get('/rekap-laporan', function () {
            return view('rekap-laporan');
        })->name('rekap-laporan');

        Route::get('/live-ranking', function () {
            return view('live-ranking');
        })->name('live-ranking');

        Route::get('/cetak-berkas', function () {
            return view('cetak-berkas');
        })->name('cetak-berkas');
        
        Route::get('/pengaturan-spmb', function () {
            return view('pengaturan-spmb');
        })->name('pengaturan-spmb');
    });

    Route::middleware(['role:superadmin|admin_sekolah'])->group(function () {
        Route::get('/pengaturan-aplikasi', function () {
            return view('panitia.pengaturan-aplikasi');
        })->name('pengaturan-aplikasi');

        // Secure Download Routes for Backup & Excel
        Route::get('/backup/download', function (Request $request) {
            $path = $request->query('path');
            if (!$path || !Storage::disk('backups')->exists($path)) {
                abort(404, 'File backup tidak ditemukan.');
            }
            return Storage::disk('backups')->download($path);
        })->name('backup.download');

        Route::get('/backup/export-excel', function () {
            return Excel::download(new ParticipantsExport, 'DATA_PESERTA_SPMB_' . date('Ymd_His') . '.xlsx');
        })->name('backup.excel');
    });

    Route::middleware(['role:superadmin'])->group(function () {
        Route::get('/informasi-sekolah', function () {
            return view('informasi-sekolah');
        })->name('informasi-sekolah');

        Route::get('/jalur-pendaftaran', function () {
            return view('jalur-pendaftaran');
        })->name('jalur-pendaftaran');
    });
});
