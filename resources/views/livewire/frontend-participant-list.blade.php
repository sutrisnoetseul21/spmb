@php
    use Illuminate\Support\Str;

    $total = $participants->total();
    $firstItem = $participants->firstItem() ?? 0;
    $lastItem = $participants->lastItem() ?? 0;
    $pageStart = max(1, $participants->currentPage() - 1);
    $pageEnd = min($participants->lastPage(), $participants->currentPage() + 1);
@endphp

<div class="participant-table-shell">
    <div class="participant-search-banner">
        <h2>Daftar Peserta SPMB {{ strtoupper((app()->bound('currentSchool') && app('currentSchool')) ? app('currentSchool')->nama_sekolah : (auth()->user()?->schoolInfo?->nama_sekolah ?? 'SEKOLAH')) }}</h2>
        <div class="participant-search-form">
            <label class="participant-search participant-search--banner">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M10.5 4a6.5 6.5 0 1 0 0 13a6.5 6.5 0 0 0 0-13Zm0-2a8.5 8.5 0 1 1 5.33 15.12l4.02 4.03a1 1 0 0 1-1.41 1.41l-4.03-4.02A8.5 8.5 0 0 1 10.5 2Z" fill="currentColor"/>
                </svg>
                <input
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Masukkan nama siswa, nomor pendaftaran, atau sekolah asal"
                >
            </label>
            <button type="button" class="participant-search-reset" wire:click="$set('search', '')">
                Reset
            </button>
        </div>
    </div>

    <div class="participant-filter-bar">
        <select wire:model.live="pathFilter" class="participant-filter-select">
            <option value="">Semua Jalur Pendaftaran</option>
            @foreach ($pathOptions as $pathId => $pathName)
                <option value="{{ $pathId }}">{{ $pathName }}</option>
            @endforeach
        </select>

        <select wire:model.live="statusFilter" class="participant-filter-select">
            <option value="">Semua Status Seleksi</option>
            @foreach ($statusOptions as $statusValue => $statusLabel)
                <option value="{{ $statusValue }}">{{ $statusLabel }}</option>
            @endforeach
        </select>
    </div>

    <div class="participant-table-wrap">
        <table class="participant-table">
            <colgroup>
                <col style="width: 10rem;">
                <col style="width: 18rem;">
                <col style="width: 16rem;">
                <col style="width: 12rem;">
                <col style="width: 10rem;">
                <col style="width: 11rem;">
            </colgroup>
            <thead>
                <tr>
                    <th>
                        <button type="button" class="sort-button" wire:click="sortBy('no_pendaftaran')">
                            <span>No. Pendaftaran</span>
                            <span class="sort-indicator {{ $sortField === 'no_pendaftaran' ? 'is-active' : '' }}">
                                {{ $sortField === 'no_pendaftaran' ? ($sortDirection === 'asc' ? '↑' : '↓') : '↕' }}
                            </span>
                        </button>
                    </th>
                    <th>
                        <button type="button" class="sort-button" wire:click="sortBy('nama_lengkap')">
                            <span>Nama Lengkap</span>
                            <span class="sort-indicator {{ $sortField === 'nama_lengkap' ? 'is-active' : '' }}">
                                {{ $sortField === 'nama_lengkap' ? ($sortDirection === 'asc' ? '↑' : '↓') : '↕' }}
                            </span>
                        </button>
                    </th>
                    <th>
                        <button type="button" class="sort-button" wire:click="sortBy('asal_sekolah')">
                            <span>Asal Sekolah</span>
                            <span class="sort-indicator {{ $sortField === 'asal_sekolah' ? 'is-active' : '' }}">
                                {{ $sortField === 'asal_sekolah' ? ($sortDirection === 'asc' ? '↑' : '↓') : '↕' }}
                            </span>
                        </button>
                    </th>
                    <th>
                        <button type="button" class="sort-button" wire:click="sortBy('jalur_masuk')">
                            <span>Jalur Masuk</span>
                            <span class="sort-indicator {{ $sortField === 'jalur_masuk' ? 'is-active' : '' }}">
                                {{ $sortField === 'jalur_masuk' ? ($sortDirection === 'asc' ? '↑' : '↓') : '↕' }}
                            </span>
                        </button>
                    </th>
                    <th>
                        <button type="button" class="sort-button" wire:click="sortBy('status_seleksi')">
                            <span>Status</span>
                            <span class="sort-indicator {{ $sortField === 'status_seleksi' ? 'is-active' : '' }}">
                                {{ $sortField === 'status_seleksi' ? ($sortDirection === 'asc' ? '↑' : '↓') : '↕' }}
                            </span>
                        </button>
                    </th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($participants as $participant)
                    <tr>
                        <td class="cell-no">{{ $participant->no_pendaftaran }}</td>
                        <td class="cell-name">{{ $participant->nama_lengkap }}</td>
                        <td>
                            <span class="cell-ellipsis" title="{{ $participant->schoolOfOrigin?->nama ?? '-' }}">
                                {{ $participant->schoolOfOrigin?->nama ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <span class="participant-badge participant-badge--path">
                                {{ $participant->admissionPath?->nama ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <span class="participant-badge {{ $this->statusClass($participant->status_seleksi) }}">
                                {{ $this->statusLabel($participant->status_seleksi) }}
                            </span>
                        </td>
                        <td class="cell-actions">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('pendaftaran.view', $participant) }}" class="action-btn btn-info" title="Lihat Detail">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 1.1rem; height: 1.1rem;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </a>

                                @if($this->canEdit($participant))
                                <a href="{{ route('pendaftaran.edit', $participant) }}" class="action-btn btn-warning" title="Edit Data">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 1.1rem; height: 1.1rem;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                    </svg>
                                </a>
                                @endif

                                @if($this->canDelete($participant))
                                <button 
                                    type="button" 
                                    wire:click="deleteParticipant({{ $participant->id }})" 
                                    wire:confirm="Apakah Anda yakin ingin menghapus data {{ $participant->nama_lengkap }}?"
                                    class="action-btn btn-danger" 
                                    title="Hapus Data"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 1.1rem; height: 1.1rem;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                    </svg>
                                </button>
                                @endif

                                <a
                                    href="{{ route('admin.students.print', $participant) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="action-btn btn-secondary"
                                    title="Cetak Berkas"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 1.1rem; height: 1.1rem;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.89l-4.72-4.72m0 0l4.72-4.72M2 9.17h12a6.75 6.75 0 016.75 6.75v3" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9V3" />
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="participant-empty">
                                <div class="participant-empty-title">Belum ada data yang cocok</div>
                                <p>Periksa nama siswa, nomor pendaftaran, sekolah asal, atau filter tabel yang dipilih.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="participant-footer">
        <div class="participant-footer-left">
            @if ($total > 0)
                Showing {{ $firstItem }} to {{ $lastItem }} of {{ $total }} {{ Str::plural('result', $total) }}
            @else
                Showing 0 result
            @endif
        </div>

        <div class="participant-footer-center">
            <label for="participant-per-page">Per page</label>
            <select id="participant-per-page" wire:model.live="perPage" class="participant-select">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
            </select>
        </div>

        <div class="participant-footer-right">
            @if ($participants->lastPage() > 1)
                <button
                    type="button"
                    class="pagination-button"
                    wire:click="previousPage"
                    @disabled($participants->onFirstPage())
                >
                    Prev
                </button>

                @for ($page = $pageStart; $page <= $pageEnd; $page++)
                    <button
                        type="button"
                        class="pagination-button {{ $participants->currentPage() === $page ? 'is-active' : '' }}"
                        wire:click="gotoPage({{ $page }})"
                    >
                        {{ $page }}
                    </button>
                @endfor

                <button
                    type="button"
                    class="pagination-button"
                    wire:click="nextPage"
                    @disabled(! $participants->hasMorePages())
                >
                    Next
                </button>
            @else
                <span class="participant-page-indicator">Halaman 1 dari 1</span>
            @endif
        </div>
    </div>
</div>
