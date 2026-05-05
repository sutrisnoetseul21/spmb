# Daftar Link Dashboard Panitia

Berikut adalah daftar link navigasi yang tersedia pada Dashboard Panitia (Frontend) beserta fungsinya.

## Navigasi Utama (Menu Utama)
| No | Nama Menu | Link URL | Deskripsi |
|:---:|:---|:---|:---|
| 1 | **Beranda** | `/dashboard-panitia` | Halaman utama dashboard panitia. |
| 2 | **Registrasi** | `/pendaftaran` | Formulir pendaftaran manual untuk menginput siswa baru. |
| 3 | **Data Siswa** | `/daftar-peserta` | Daftar seluruh calon siswa yang telah terdaftar. |
| 4 | **Pindah Jalur** | `/pindah-jalur` | Fitur untuk memindahkan siswa antar jalur pendaftaran. |
| 5 | **Berkas Siswa** | `/pendaftaran/berkas` | Manajemen dan verifikasi dokumen persyaratan siswa. |
| 6 | **Cetak Berkas** | `/cetak-berkas` | Mencetak bukti pendaftaran, nomor ujian, dsb. |

## Menu Tambahan (Dashboard Cards)
| Nama Fitur | Link URL | Fungsi |
|:---|:---|:---|
| **Cabut Berkas** | `/cabut-berkas` | Memproses pembatalan pendaftaran siswa. |
| **Verifikasi & Pengumuman** | `/verifikasi-pengumuman` | Pusat verifikasi dan pengumuman hasil (Placeholder). |
| **Rekap & Laporan** | `/rekap-laporan` | Melihat statistik pendaftaran dan laporan harian. |
| **Live Ranking** | `/live-ranking` | Memantau peringkat siswa secara real-time. |
| **Pengaturan SPMB** | `/pengaturan-spmb` | Mengatur profil sekolah, kuota jalur, dan jadwal. |
| **Pengaturan Aplikasi** | `/pengaturan-aplikasi` | Mengatur branding dan konfigurasi sistem aplikasi (Hanya Admin). |

## Menu Akun & Profil
| Nama Menu | Link URL | Fungsi |
|:---|:---|:---|
| **Edit Profil** | `/adminspmb/profile` | Mengubah informasi akun pengguna. |
| **Ganti Password** | `/adminspmb/profile#password` | Mengubah kata sandi akun. |
| **Beranda Utama** | `/` | Kembali ke halaman depan publik. |

## Menu Khusus (Hanya Superadmin)
| Nama Menu | Link URL | Fungsi |
|:---|:---|:---|
| **Informasi Sekolah** | `/informasi-sekolah` | Pengaturan mendalam informasi sekolah. |
| **Jalur Pendaftaran** | `/jalur-pendaftaran` | Manajemen master jalur pendaftaran. |

> [!NOTE]
> Akses ke menu di atas diatur secara granular melalui sistem **Izin Akses Menu**. Panitia (Inputer) hanya dapat melihat menu yang telah diaktifkan oleh Admin Sekolah melalui Pengaturan Aplikasi.
>
> Superadmin dan Admin Sekolah memiliki akses penuh secara default. Akun Panitia dilarang mengakses `/adminspmb`.
