<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Pendaftaran - {{ $student->nama_lengkap }}</title>
    <style>
        :root {
            --ink: #0f172a;
            --muted: #475569;
            --line: #cbd5e1;
            --soft: #f8fafc;
            --brand: #0f766e;
            --brand-soft: #ccfbf1;
            --accent: #b45309;
            --accent-soft: #fef3c7;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: #e2e8f0;
        }

        .page {
            max-width: 960px;
            margin: 24px auto;
            background: #fff;
            padding: 32px;
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.12);
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }

        .toolbar a,
        .toolbar button {
            border: 0;
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .toolbar .print-btn {
            background: var(--brand);
            color: #fff;
        }

        .toolbar .back-btn {
            background: #e2e8f0;
            color: var(--ink);
        }

        .hero {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 22px 24px;
            border: 2px solid var(--brand);
            background: linear-gradient(135deg, var(--brand-soft), #ffffff);
            border-radius: 20px;
            margin-bottom: 22px;
        }

        .hero h1 {
            margin: 0 0 8px;
            font-size: 28px;
        }

        .hero p {
            margin: 0;
            color: var(--muted);
        }

        .hero-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
        }

        .badge {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 999px;
            border: 1px solid rgba(15, 118, 110, 0.24);
            background: #fff;
            font-size: 13px;
            font-weight: 700;
        }

        .section {
            margin-bottom: 20px;
            border: 1px solid var(--line);
            border-radius: 18px;
            overflow: hidden;
        }

        .section-title {
            margin: 0;
            padding: 14px 18px;
            font-size: 16px;
            font-weight: 700;
            background: var(--soft);
            border-bottom: 1px solid var(--line);
        }

        .section-body {
            padding: 18px;
        }

        .grid {
            display: grid;
            gap: 14px;
        }

        .grid.two {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .grid.three {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .span-2 {
            grid-column: span 2;
        }

        .span-3 {
            grid-column: span 3;
        }

        .field {
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 12px 14px;
            background: #fff;
            min-height: 74px;
        }

        .field.featured {
            border-color: #f59e0b;
            background: linear-gradient(180deg, var(--accent-soft), #fff);
        }

        .label {
            margin: 0 0 8px;
            font-size: 12px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .value {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.5;
            word-break: break-word;
        }

        .value.large {
            font-size: 22px;
            font-weight: 800;
            color: var(--accent);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th,
        td {
            padding: 10px 12px;
            border: 1px solid var(--line);
            text-align: left;
            vertical-align: top;
        }

        th {
            background: var(--soft);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--muted);
        }

        .empty {
            color: #64748b;
            font-style: italic;
        }

        .footer-note {
            margin-top: 24px;
            font-size: 12px;
            color: #64748b;
            text-align: right;
        }

        @page {
            size: A4;
            margin: 10mm;
        }

        @media print {
            body {
                background: #fff;
            }

            .page {
                margin: 0;
                max-width: none;
                padding: 0;
                box-shadow: none;
            }

            .toolbar {
                display: none;
            }

            .hero {
                display: flex;
                flex-direction: row;
                align-items: flex-start;
            }

            .grid.two {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .grid.three {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .span-2 {
                grid-column: span 2;
            }

            .span-3 {
                grid-column: span 3;
            }

            .section-body {
                padding: 14px;
            }

            .field {
                min-height: 64px;
                padding: 10px 12px;
            }

            .hero h1 {
                font-size: 24px;
            }

            .value {
                font-size: 14px;
            }

            .value.large {
                font-size: 20px;
            }

            table {
                font-size: 12px;
            }

            th,
            td {
                padding: 8px 10px;
            }

            .section,
            .hero,
            .field {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }

        @media screen and (max-width: 768px) {
            .page {
                padding: 18px;
                margin: 0;
            }

            .hero,
            .toolbar {
                flex-direction: column;
            }

            .grid.two,
            .grid.three {
                grid-template-columns: 1fr;
            }

            .span-2,
            .span-3 {
                grid-column: auto;
            }
        }
    </style>
</head>
<body>
@php
    $value = fn ($item) => filled($item) ? $item : '-';
    $date = fn ($item) => $item ? $item->format('d M Y') : '-';
    $bool = fn ($item) => $item ? 'Ya' : 'Tidak';
    $gender = match ($student->jenis_kelamin) {
        'L' => 'Laki-laki',
        'P' => 'Perempuan',
        default => '-',
    };
    $status = match ($student->status_seleksi) {
        'draft' => 'Draft',
        'verified' => 'Terverifikasi',
        'accepted' => 'Diterima',
        'rejected' => 'Ditolak',
        'reserve' => 'Cadangan',
        default => $value($student->status_seleksi),
    };
@endphp

<div class="page">
    <div class="toolbar">
        <a href="{{ url()->previous() }}" class="back-btn">Kembali</a>
        <button type="button" class="print-btn" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="hero">
        <div>
            <h1>Bukti Detail Pendaftaran</h1>
            <p>{{ $value($student->schoolInfo?->nama_sekolah) }} - {{ $value($student->academicYear?->nama) }}</p>
            <div class="hero-badges">
                <span class="badge">No. Pendaftaran: {{ $value($student->no_pendaftaran) }}</span>
                <span class="badge">NISN: {{ $value($student->nisn) }}</span>
                <span class="badge">Status: {{ $status }}</span>
            </div>
        </div>
        <div>
            <div class="field featured">
                <p class="label">Nama Lengkap</p>
                <p class="value large">{{ $value($student->nama_lengkap) }}</p>
            </div>
        </div>
    </div>

    <section class="section">
        <h2 class="section-title">Informasi Pendaftaran</h2>
        <div class="section-body">
            <div class="grid two">
                <div class="field featured">
                    <p class="label">No Pendaftaran</p>
                    <p class="value large">{{ $value($student->no_pendaftaran) }}</p>
                </div>
                <div class="field">
                    <p class="label">Tanggal Mendaftar</p>
                    <p class="value">{{ $date($student->tanggal_mendaftar) }}</p>
                </div>
                <div class="field">
                    <p class="label">Sekolah Tujuan</p>
                    <p class="value">{{ $value($student->schoolInfo?->nama_sekolah) }}</p>
                </div>
                <div class="field">
                    <p class="label">Sekolah Asal</p>
                    <p class="value">{{ $value($student->schoolOfOrigin?->nama) }}</p>
                </div>
                <div class="field">
                    <p class="label">Jalur Pendaftaran</p>
                    <p class="value">{{ $value($student->admissionPath?->nama) }}</p>
                </div>
                <div class="field">
                    <p class="label">Status Seleksi</p>
                    <p class="value">{{ $status }}</p>
                </div>
                <div class="field span-2">
                    <p class="label">Catatan Verifikasi</p>
                    <p class="value">{{ $value($student->catatan_verifikasi) }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <h2 class="section-title">Identitas Siswa</h2>
        <div class="section-body">
            <div class="grid two">
                <div class="field">
                    <p class="label">Nama Lengkap</p>
                    <p class="value">{{ $value($student->nama_lengkap) }}</p>
                </div>
                <div class="field">
                    <p class="label">Jenis Kelamin</p>
                    <p class="value">{{ $gender }}</p>
                </div>
                <div class="field">
                    <p class="label">NIK</p>
                    <p class="value">{{ $value($student->nik) }}</p>
                </div>
                <div class="field">
                    <p class="label">No KK</p>
                    <p class="value">{{ $value($student->no_kk) }}</p>
                </div>
                <div class="field">
                    <p class="label">Tempat Lahir</p>
                    <p class="value">{{ $value($student->tempat_lahir) }}</p>
                </div>
                <div class="field">
                    <p class="label">Tanggal Lahir</p>
                    <p class="value">{{ $date($student->tanggal_lahir) }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <h2 class="section-title">Alamat dan Kontak</h2>
        <div class="section-body">
            <div class="grid three">
                <div class="field span-3">
                    <p class="label">Alamat Jalan</p>
                    <p class="value">{{ $value($student->alamat_jalan) }}</p>
                </div>
                <div class="field">
                    <p class="label">Dusun</p>
                    <p class="value">{{ $value($student->dusun) }}</p>
                </div>
                <div class="field">
                    <p class="label">RT / RW</p>
                    <p class="value">{{ $value($student->rt) }} / {{ $value($student->rw) }}</p>
                </div>
                <div class="field">
                    <p class="label">Kode Pos</p>
                    <p class="value">{{ $value($student->kodepos) }}</p>
                </div>
                <div class="field">
                    <p class="label">Desa/Kelurahan</p>
                    <p class="value">{{ $value($student->desa_kelurahan) }}</p>
                </div>
                <div class="field">
                    <p class="label">Kecamatan</p>
                    <p class="value">{{ $value($student->kecamatan) }}</p>
                </div>
                <div class="field">
                    <p class="label">Kabupaten/Kota</p>
                    <p class="value">{{ $value($student->kabupaten_kota) }}</p>
                </div>
                <div class="field">
                    <p class="label">No HP Ortu</p>
                    <p class="value">{{ $value($student->no_hp_ortu) }}</p>
                </div>
                <div class="field">
                    <p class="label">Email</p>
                    <p class="value">{{ $value($student->email) }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <h2 class="section-title">Orang Tua dan Nilai</h2>
        <div class="section-body">
            <div class="grid three">
                <div class="field">
                    <p class="label">Nama Ayah</p>
                    <p class="value">{{ $value($student->parent?->nama_ayah) }}</p>
                </div>
                <div class="field">
                    <p class="label">Nama Ibu</p>
                    <p class="value">{{ $value($student->parent?->nama_ibu) }}</p>
                </div>
                <div class="field">
                    <p class="label">Nama Wali</p>
                    <p class="value">{{ $value($student->parent?->nama_wali) }}</p>
                </div>
                <div class="field">
                    <p class="label">Pekerjaan Ayah</p>
                    <p class="value">{{ $value($student->parent?->pekerjaan_ayah) }}</p>
                </div>
                <div class="field">
                    <p class="label">Pekerjaan Ibu</p>
                    <p class="value">{{ $value($student->parent?->pekerjaan_ibu) }}</p>
                </div>
                <div class="field">
                    <p class="label">Pekerjaan Wali</p>
                    <p class="value">{{ $value($student->parent?->pekerjaan_wali) }}</p>
                </div>
                <div class="field">
                    <p class="label">Rata-rata Rapor</p>
                    <p class="value">{{ $value($student->grade?->rata_rata_rapor) }}</p>
                </div>
                <div class="field">
                    <p class="label">TKA Matematika</p>
                    <p class="value">{{ $value($student->grade?->nilai_tka_mtk) }}</p>
                </div>
                <div class="field featured">
                    <p class="label">Skor Akhir</p>
                    <p class="value large">{{ $value($student->grade?->skor_akhir) }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <h2 class="section-title">Prestasi, Dokumen, dan Bantuan</h2>
        <div class="section-body">
            <p class="label" style="margin-bottom: 10px;">Prestasi</p>
            <table>
                <thead>
                    <tr>
                        <th>Nama Lomba</th>
                        <th>Tingkat</th>
                        <th>Tahun</th>
                        <th>Peringkat</th>
                        <th>Skor</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($student->achievements as $achievement)
                        <tr>
                            <td>{{ $value($achievement->nama_lomba) }}</td>
                            <td>{{ $value($achievement->tingkat) }}</td>
                            <td>{{ $value($achievement->tahun) }}</td>
                            <td>{{ $value($achievement->peringkat) }}</td>
                            <td>{{ $value($achievement->skor) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">Belum ada data prestasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <p class="label" style="margin: 18px 0 10px;">Dokumen</p>
            <table>
                <thead>
                    <tr>
                        <th>Jenis</th>
                        <th>Status</th>
                        <th>File</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($student->documents as $document)
                        <tr>
                            <td>{{ $value($document->jenis_dokumen) }}</td>
                            <td>{{ ucfirst($value($document->status)) }}</td>
                            <td>{{ $value($document->file_path) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty">Belum ada dokumen.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <p class="label" style="margin: 18px 0 10px;">Kartu Bantuan</p>
            <table>
                <thead>
                    <tr>
                        <th>Jenis</th>
                        <th>Nomor Kartu</th>
                        <th>Nama di Kartu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($student->welfares as $welfare)
                        <tr>
                            <td>{{ $value($welfare->jenis) }}</td>
                            <td>{{ $value($welfare->nomor_kartu) }}</td>
                            <td>{{ $value($welfare->nama_di_kartu) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty">Belum ada kartu bantuan tambahan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="grid two" style="margin-top: 18px;">
                <div class="field">
                    <p class="label">Punya KIP</p>
                    <p class="value">{{ $bool($student->punya_kip) }}</p>
                </div>
                <div class="field">
                    <p class="label">Nomor KIP</p>
                    <p class="value">{{ $value($student->nomor_kip) }}</p>
                </div>
            </div>
        </div>
    </section>

    <p class="footer-note">Dicetak pada {{ now()->format('d M Y H:i') }}</p>
</div>

<script>
    window.addEventListener('load', function () {
        setTimeout(function () {
            window.print();
        }, 250);
    });
</script>
</body>
</html>
