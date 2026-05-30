<div class="rekap-container">
    <style>
        .rekap-container {
            max-width: 72rem; margin: 0 auto;
        }
        .filter-section {
            background: white; padding: 1.5rem; border-radius: 1rem;
            margin-bottom: 2rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: center;
            border: 1px solid rgba(0,0,0,0.04);
        }
        .filter-group { display: flex; flex-direction: column; gap: 0.5rem; }
        .filter-label { font-size: 0.875rem; font-weight: 700; color: #64748b; }
        .filter-select, .filter-date {
            padding: 0.625rem 1rem; border-radius: 0.5rem; border: 1.5px solid #e2e8f0;
            font-family: inherit; font-size: 0.9375rem; color: #1e293b;
            background: #f8fafc; cursor: pointer; transition: all 0.2s;
        }
        .filter-select:focus, .filter-date:focus {
            outline: none; border-color: var(--primary, #0077b6); background: white;
            box-shadow: 0 0 0 3px rgba(0, 119, 182, 0.1);
        }

        .summary-card-rekap {
            background: white; border-radius: 1rem; overflow: hidden;
            border: 1px solid rgba(0,0,0,0.04); margin-bottom: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }
        .summary-header {
            background: linear-gradient(90deg, #00b4d8, #0077b6); color: white;
            padding: 1.25rem 1.5rem; display: flex; justify-content: space-between; align-items: center;
        }
        .summary-header h3 { font-size: 1.125rem; font-weight: 800; }
        .summary-table { width: 100%; border-collapse: collapse; }
        .summary-table th { background: #f1f5f9; padding: 1rem; text-align: left; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; }
        .summary-table td { padding: 1.25rem 1rem; border-bottom: 1px solid #f1f5f9; font-size: 0.9375rem; }
        .summary-table tr:last-child td { border-bottom: none; }
        .badge-path { padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.75rem; font-weight: 700; }
        
        .grid-details {
            display: grid; grid-template-columns: 1fr;
            gap: 1.5rem; margin-top: 2rem;
        }
        @media (min-width: 1024px) {
            .grid-details { grid-template-columns: repeat(4, 1fr); }
        }
        .detail-card {
            background: white; border-radius: 1rem; padding: 1.5rem;
            border: 1px solid rgba(0,0,0,0.04); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }
        .detail-card-header { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid #f1f5f9; }
        .detail-card-title { font-size: 1rem; font-weight: 800; color: #1e293b; }
        .range-item { display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px dashed #e2e8f0; }
        .range-item:last-child { border-bottom: none; }
        .range-name { font-size: 0.875rem; color: #475569; font-weight: 500; }
        .range-count { font-size: 1rem; font-weight: 800; color: #0f172a; background: #f1f5f9; padding: 0.25rem 0.75rem; border-radius: 0.5rem; }

        .empty-state-rekap { text-align: center; padding: 4rem 2rem; background: white; border-radius: 1rem; color: #94a3b8; }
        
        /* Loading overlay */
        .loading-overlay {
            position: absolute; inset: 0; background: rgba(255,255,255,0.7);
            display: flex; align-items: center; justify-content: center; z-index: 20;
            backdrop-filter: blur(2px);
        }
    </style>

    <div class="filter-section">
        <div class="filter-group">
            <label class="filter-label">Tipe Laporan</label>
            <select wire:model.live="type" class="filter-select">
                <option value="overall">Rekapitulasi Keseluruhan</option>
                <option value="daily">Rekapitulasi Harian</option>
            </select>
        </div>

        @if($type === 'daily')
        <div class="filter-group" wire:transition>
            <label class="filter-label">Pilih Tanggal</label>
            @if(isset($scheduledDates) && count($scheduledDates) > 0)
                <select wire:model.live="selectedDate" class="filter-select">
                    @foreach($scheduledDates as $date)
                        <option value="{{ $date }}">{{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}</option>
                    @endforeach
                </select>
            @else
                <input type="date" wire:model.live="selectedDate" class="filter-date">
            @endif
        </div>
        @endif

        <div style="margin-left: auto; text-align: right;">
            <p class="filter-label">Update Terakhir</p>
            <p style="font-size: 0.875rem; font-weight: 700; color: #0f172a;">{{ now()->format('d M Y, H:i') }} WIB</p>
        </div>
    </div>

    <div style="position: relative;">
        <div wire:loading class="loading-overlay">
            <div style="font-weight: 700; color: var(--primary);">Memuat data...</div>
        </div>

        @if(count($pathStats) > 0)
        <!-- Summary Table -->
        <div class="summary-card-rekap">
            <div class="summary-header">
                <h3>📊 Ringkasan Pendaftar</h3>
                <span style="font-size: 0.875rem; opacity: 0.8;">{{ $type === 'daily' ? 'Hari Ini' : 'Total Masuk' }}</span>
            </div>
            <div style="overflow-x: auto;">
                <table class="summary-table">
                    <thead>
                        <tr>
                            <th>Jalur Pendaftaran</th>
                            <th style="text-align: center;">Kuota</th>
                            <th style="text-align: center;">Pendaftar Terverifikasi</th>
                            <th style="text-align: center;">Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pathStats as $item)
                        <tr>
                            <td>
                                <div style="font-weight: 800; color: #1e293b;">{{ $item['path']->nama }}</div>
                                <div style="font-size: 0.75rem; color: #64748b;">Seleksi Berdasarkan: {{ ucfirst($item['path']->dasar_seleksi) }}</div>
                            </td>
                            <td style="text-align: center; font-weight: 700;">{{ $item['path']->kuota }}</td>
                            <td style="text-align: center;">
                                <span style="font-size: 1.125rem; font-weight: 800; color: var(--primary);">{{ $item['total'] }}</span>
                                <span style="font-size: 0.75rem; color: #94a3b8;">Siswa</span>
                            </td>
                            <td style="text-align: center;">
                                @php
                                    $fillPercent = $item['path']->kuota > 0 ? round(($item['total'] / $item['path']->kuota) * 100) : 0;
                                    $color = $fillPercent >= 100 ? '#ef4444' : ($fillPercent >= 80 ? '#f59e0b' : '#10b981');
                                @endphp
                                <div style="display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                                    <div style="flex-grow: 1; height: 6px; background: #e2e8f0; border-radius: 3px; max-width: 80px; position: relative;">
                                        <div style="position: absolute; left: 0; top: 0; height: 100%; width: {{ min($fillPercent, 100) }}%; background: {{ $color }}; border-radius: 3px;"></div>
                                    </div>
                                    <span style="font-size: 0.875rem; font-weight: 800; color: {{ $color }};">{{ $fillPercent }}%</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <h2 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
            <span>🔍</span> Analisis Sebaran Data
        </h2>

        <!-- Detail Grid -->
        <div class="grid-details">
            @foreach($pathStats as $item)
                @if(count($item['stats']) > 0)
                <div class="detail-card">
                    <div class="detail-card-header">
                        <span style="font-size: 1.5rem;">{{ $item['type'] === 'jarak' ? '📍' : '🏆' }}</span>
                        <div>
                            <div class="detail-card-title">{{ $item['path']->nama }}</div>
                            <div style="font-size: 0.75rem; color: #64748b;">Sebaran Berdasarkan {{ $item['type'] === 'jarak' ? 'Jarak Rumah' : 'Skor Akhir' }}</div>
                        </div>
                    </div>
                    <div class="range-list">
                        @foreach($item['stats'] as $stat)
                        <div class="range-item">
                            <span class="range-name">{{ $stat['name'] }}</span>
                            <span class="range-count">{{ $stat['count'] }} <small style="font-weight: 500; font-size: 0.7rem; color: #64748b;">Siswa</small></span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            @endforeach
        </div>

        @else
        <div class="empty-state-rekap">
            <div style="font-size: 3rem; margin-bottom: 1rem;">📅</div>
            <h3 style="font-weight: 800; color: #475569; margin-bottom: 0.5rem;">Belum Ada Data</h3>
            <p style="font-size: 0.9375rem;">Tidak ditemukan pendaftar terverifikasi untuk kriteria ini.</p>
        </div>
        @endif
    </div>
</div>
