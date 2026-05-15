<?php

namespace App\Livewire;

use App\Models\AdmissionPath;
use App\Models\SchoolOfOrigin;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class FrontendParticipantList extends Component
{
    use WithPagination;

    public string $search = '';

    public int $perPage = 10;

    public string $pathFilter = '';

    public string $statusFilter = '';

    public string $sortField = 'created_at';
    public string $sortDirection = 'desc';
    
    public string $currentTab = 'verified'; // verified, draft, deleted
    public bool $showDeleteModal = false;
    public bool $showStatusModal = false;
    public $selectedStudentId; // Can be single ID or array of IDs for bulk
    public string $selectedStatus = '';
    public string $deleteReason = '';
    public bool $releaseDistance = true; // Option to unlink distance measurement on delete

    // Link Distance Properties
    public bool $showLinkModal = false;
    public string $linkSearch = '';
    public $selectedMeasurementId = null;
    
    public array $selectedParticipants = [];
    public bool $selectAll = false;

    // Column Visibility
    public array $visibleColumns = [
        'no_pendaftaran' => true,
        'nama_lengkap' => true,
        'asal_sekolah' => true,
        'jalur' => true,
        'jarak_nilai' => true,
        'status' => true,
        'penginput' => true,
    ];

    public function mount(): void
    {
        if (session()->has('participant_list_columns')) {
            $this->visibleColumns = array_merge($this->visibleColumns, session('participant_list_columns'));
        }

        // Permission check for panitia
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            $hasDaftarPeserta = auth()->user()->dashboard_permissions['daftar_peserta'] ?? false;
            $hasBerkasSiswa = auth()->user()->dashboard_permissions['berkas_siswa'] ?? false;
            
            if (!$hasDaftarPeserta && !$hasBerkasSiswa) {
                $this->hasPermission = false;
                return;
            }
        }
    }

    public function toggleColumn(string $column): void
    {
        $this->visibleColumns[$column] = !$this->visibleColumns[$column];
        session(['participant_list_columns' => $this->visibleColumns]);
    }

    public bool $confirmDeleteCheck = false;

    // Status Modal Properties
    public string $statusReason = '';
    public array $statusCheckboxes = [];

    // Lightweight Quick Edit Properties
    public bool $showQuickEdit = false;
    public string $editSection = ''; // identitas, nilai, alamat
    public $editData = [];
    public bool $hasPermission = true;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function updatingPathFilter(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedSelectAll($value): void
    {
        if ($value) {
            $this->selectedParticipants = $this->getParticipantsQuery()
                ->paginate($this->perPage)
                ->pluck('id')
                ->map(fn($id) => (string)$id)
                ->toArray();
        } else {
            $this->selectedParticipants = [];
        }
    }

    public function updatedSelectedParticipants(): void
    {
        $this->selectAll = false;
    }

    public function setTab(string $tab): void
    {
        $this->currentTab = $tab;
        $this->selectedParticipants = [];
        $this->selectAll = false;
        $this->statusFilter = ''; // Reset status filter when changing tab
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';

            return;
        }

        $this->sortField = $field;
        $this->sortDirection = $field === 'created_at' ? 'desc' : 'asc';
        $this->resetPage();
    }

    public function statusLabel(string $state): string
    {
        return match ($state) {
            'draft' => 'Draft',
            'verified' => 'Verifikasi',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
            'reserve' => 'Cadangan',
            'withdrawn' => 'Cabut Berkas',
            default => ucfirst(str_replace('_', ' ', $state)),
        };
    }

    public function statusClass(string $state): string
    {
        return match ($state) {
            'draft' => 'participant-badge--draft',
            'verified' => 'participant-badge--verified',
            'accepted' => 'participant-badge--accepted',
            'rejected' => 'participant-badge--rejected',
            'reserve' => 'participant-badge--reserve',
            'withdrawn' => 'participant-badge--withdrawn',
            default => 'participant-badge--draft',
        };
    }

    public function canEdit(Student $student): bool
    {
        $user = auth()->user();
        
        // Superadmin can edit
        if ($user->hasRole('superadmin')) return true;
        
        // Admin sekolah can edit
        if ($user->hasRole('admin_sekolah')) return true;
        
        // Verifikator (berkas_siswa) can edit
        if ($user->dashboard_permissions['berkas_siswa'] ?? false) return true;
        
        // Inputer can edit if they created it
        if ($user->hasRole('input_peserta') && $student->created_by === $user->id) return true;
        
        return false;
    }

    public $viewUkurJarakStudentId;
    public $showUkurJarakViewModal = false;

    public function openUkurJarakViewModal(int $id): void
    {
        $this->viewUkurJarakStudentId = $id;
        $this->showUkurJarakViewModal = true;
    }

    public function getUkurJarakStudentProperty()
    {
        if (!$this->viewUkurJarakStudentId) return null;
        return Student::with('documents')->find($this->viewUkurJarakStudentId);
    }

    public function canDelete(Student $student): bool
    {
        $user = auth()->user();
        
        // Superadmin and Admin Sekolah can delete
        if ($user->hasAnyRole(['superadmin', 'admin_sekolah'])) return true;
        
        // Verifikator (berkas_siswa) can delete
        if ($user->dashboard_permissions['berkas_siswa'] ?? false) return true;
        
        // Inputer can delete if they created it
        if ($user->hasRole('input_peserta') && $student->created_by === $user->id) return true;
        
        return false;
    }

    public function deleteParticipant(int $id): void
    {
        $this->selectedStudentId = $id;
        $this->deleteReason = '';
        $this->confirmDeleteCheck = false;
        $this->showDeleteModal = true;
    }

    public function confirmDelete(): void
    {
        $this->validate([
            'deleteReason' => 'required|min:5',
        ], [
            'deleteReason.required' => 'Alasan penghapusan wajib diisi.',
            'deleteReason.min' => 'Alasan minimal 5 karakter.',
        ]);

        $ids = is_array($this->selectedStudentId) ? $this->selectedStudentId : [$this->selectedStudentId];
        
        foreach ($ids as $id) {
            $student = Student::find($id);
            if ($student && $this->canDelete($student)) {
                // Logika Lepas Link Jarak jika opsi dipilih
                if ($this->releaseDistance && $student->distance_measurement_id) {
                    $dm = \App\Models\DistanceMeasurement::find($student->distance_measurement_id);
                    if ($dm) {
                        $dm->update(['is_used' => false]);
                    }
                    $student->update([
                        'distance_measurement_id' => null,
                        'jarak_sekolah_meter' => 0
                    ]);
                }

                $student->update([
                    'deleted_by' => auth()->id(),
                    'alasan_hapus' => $this->deleteReason,
                ]);
                $student->delete();
            }
        }
        
        $this->showDeleteModal = false;
        $this->selectedStudentId = null;
        $this->deleteReason = '';
        $this->releaseDistance = true;
        $this->selectedParticipants = [];
        $this->selectAll = false;

        $this->dispatch('notify', ['type' => 'success', 'message' => count($ids) . ' data peserta berhasil dipindahkan ke Sampah.']);
    }

    public function bulkDelete(): void
    {
        // Enforce permissions: Only Superadmin and Admin Sekolah
        if (!auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Hanya Admin yang dapat melakukan hapus massal.']);
            return;
        }

        if (empty($this->selectedParticipants)) return;
        
        $this->selectedStudentId = $this->selectedParticipants;
        $this->deleteReason = '';
        $this->confirmDeleteCheck = false;
        $this->showDeleteModal = true;
    }

    public function openStatusModal(int $id): void
    {
        $student = Student::find($id);
        if ($student) {
            $this->selectedStudentId = $id;
            $this->selectedStatus = $student->status_seleksi;
            $this->statusReason = '';
            $this->statusCheckboxes = [];
            $this->showStatusModal = true;
        }
    }

    public function getSelectedStudentProperty()
    {
        return Student::find($this->selectedStudentId);
    }

    public function getStatusHistoriesProperty()
    {
        if (!$this->selectedStudentId) return collect();
        return \App\Models\StatusChangeHistory::where('student_id', $this->selectedStudentId)
            ->with('user')
            ->latest()
            ->get();
    }

    public function updateStatus(): void
    {
        // Enforce permissions: Superadmin, Admin Sekolah, or Panitia with 'berkas_siswa' permission
        $user = auth()->user();
        if (!$user->hasAnyRole(['superadmin', 'admin_sekolah']) && !($user->dashboard_permissions['berkas_siswa'] ?? false)) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Anda tidak memiliki izin untuk mengubah status peserta.']);
            return;
        }

        $student = Student::find($this->selectedStudentId);
        if (!$student) return;

        $oldStatus = $student->status_seleksi;
        $newStatus = $this->selectedStatus;

        if ($oldStatus === $newStatus) {
            $this->showStatusModal = false;
            return;
        }

        // Validation based on status change
        $rules = [
            'statusReason' => 'required|min:5',
            'statusCheckboxes' => 'required|array|min:1',
        ];
        $messages = [
            'statusReason.required' => 'Alasan perubahan status wajib diisi.',
            'statusReason.min' => 'Alasan minimal 5 karakter.',
            'statusCheckboxes.required' => 'Anda harus menyetujui pernyataan konfirmasi.',
            'statusCheckboxes.min' => 'Anda harus menyetujui pernyataan konfirmasi.',
        ];

        $this->validate($rules, $messages);

        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            $note = "[" . now()->format('d/m/Y H:i') . "] Status diubah dari {$this->statusLabel($oldStatus)} ke {$this->statusLabel($newStatus)}.\nAlasan: " . $this->statusReason;
            $updatedVerificationNote = $student->catatan_verifikasi ? $student->catatan_verifikasi . "\n\n" . $note : $note;

            $student->update([
                'status_seleksi' => $newStatus,
                'catatan_verifikasi' => $updatedVerificationNote
            ]);

            \App\Models\StatusChangeHistory::create([
                'student_id' => $student->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'changed_by_user_id' => auth()->id(),
                'alasan' => $this->statusReason,
            ]);

            \Illuminate\Support\Facades\DB::commit();

            $this->showStatusModal = false;
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Status peserta berhasil diperbarui.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Gagal memperbarui status: ' . $e->getMessage()]);
        }
    }

    public function bulkVerify(): void
    {
        // Enforce permissions: Only Superadmin and Admin Sekolah
        if (!auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Hanya Admin yang dapat melakukan verifikasi massal.']);
            return;
        }

        if (empty($this->selectedParticipants)) return;

        $count = 0;
        foreach ($this->selectedParticipants as $id) {
            $student = Student::find($id);
            if ($student && $student->status_seleksi === 'draft') {
                $student->update(['status_seleksi' => 'verified']);
                $count++;
            }
        }

        $this->selectedParticipants = [];
        $this->selectAll = false;
        $this->dispatch('notify', ['type' => 'success', 'message' => "$count peserta berhasil diverifikasi."]);
    }

    public function verifyParticipant(int $id): void
    {
        $student = Student::find($id);
        if ($student && $student->status_seleksi === 'draft') {
            $student->update(['status_seleksi' => 'verified']);
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Peserta berhasil diverifikasi.']);
        }
    }

    public function restoreParticipant(int $id): void
    {
        $student = Student::withTrashed()->find($id);
        if ($student) {
            $student->restore();
            $student->update([
                'deleted_by' => null,
                'alasan_hapus' => null,
            ]);
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Data peserta berhasil dipulihkan.']);
        }
    }

    public function forceDeleteParticipant(int $id): void
    {
        if (!auth()->user()->hasRole('superadmin')) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Hanya Superadmin yang dapat menghapus permanen.']);
            return;
        }

        $student = Student::withTrashed()->find($id);
        if ($student) {
            // Otomatis lepaskan link jarak jika ada agar statusnya kembali 'tidak digunakan'
            if ($student->distance_measurement_id) {
                $dm = \App\Models\DistanceMeasurement::find($student->distance_measurement_id);
                if ($dm) {
                    $dm->update(['is_used' => false]);
                }
            }

            // Hapus file dokumen dari storage
            foreach ($student->documents as $doc) {
                if ($doc->file_path) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($doc->file_path);
                }
            }

            // Hapus relasi terkait
            $student->documents()->delete();
            $student->parent()->delete();
            $student->grade()->delete();
            $student->achievements()->delete();
            $student->welfares()->delete();
            $student->statusChangeHistories()->delete();

            // Hapus permanen
            $student->forceDelete();
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Data peserta berhasil dihapus permanen beserta seluruh berkasnya.']);
        }
    }

    public function unlinkDistance(int $id): void
    {
        if (!auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Hanya Admin/Superadmin yang dapat melepas link jarak.']);
            return;
        }

        $student = Student::find($id);
        if ($student && $student->distance_measurement_id) {
            $dm = \App\Models\DistanceMeasurement::find($student->distance_measurement_id);
            if ($dm) {
                $dm->update(['is_used' => false]);
            }
            
            $student->update([
                'distance_measurement_id' => null,
                'jarak_sekolah_meter' => 0
            ]);

            $this->dispatch('notify', ['type' => 'success', 'message' => 'Link ukur jarak berhasil dilepaskan.']);
        }
    }

    public function openLinkModal(int $studentId): void
    {
        $this->selectedStudentId = $studentId;
        $student = Student::find($studentId);
        if ($student) {
            $this->linkSearch = $student->nama_lengkap;
            $this->selectedMeasurementId = null;
            $this->showLinkModal = true;
        }
    }

    public function linkDistance(int $measurementId): void
    {
        if (!auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Hanya Admin yang dapat memasang link jarak.']);
            return;
        }

        $student = Student::find($this->selectedStudentId);
        $dm = \App\Models\DistanceMeasurement::find($measurementId);

        if ($student && $dm) {
            if ($dm->is_used) {
                $this->dispatch('notify', ['type' => 'error', 'message' => 'Data ukur jarak ini sudah digunakan oleh siswa lain.']);
                return;
            }

            // Jika sebelumnya sudah ada link, lepaskan dulu
            if ($student->distance_measurement_id) {
                $oldDm = \App\Models\DistanceMeasurement::find($student->distance_measurement_id);
                if ($oldDm) $oldDm->update(['is_used' => false]);
            }

            $student->update([
                'distance_measurement_id' => $dm->id,
                'jarak_sekolah_meter' => $dm->jarak_meter
            ]);

            $dm->update(['is_used' => true]);

            $this->showLinkModal = false;
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Link ukur jarak berhasil dipasang.']);
        }
    }

    public function getAvailableMeasurementsProperty()
    {
        if (!$this->showLinkModal) return collect();

        return \App\Models\DistanceMeasurement::where('is_used', false)
            ->where(function($query) {
                $query->where('nama_lengkap', 'like', '%' . $this->linkSearch . '%')
                    ->orWhere('nik', 'like', '%' . $this->linkSearch . '%')
                    ->orWhere('nisn', 'like', '%' . $this->linkSearch . '%');
            })
            ->latest()
            ->limit(10)
            ->get();
    }

    public function openQuickEdit(int $id, string $section): void
    {
        $student = Student::with(['grade'])->find($id);
        if (!$student) return;

        $this->selectedStudentId = $id;
        $this->editSection = $section;
        
        if ($section === 'identitas') {
            $this->editData = [
                'nama_lengkap' => $student->nama_lengkap,
                'nisn' => $student->nisn,
                'nik' => $student->nik,
                'no_hp' => $student->no_hp,
            ];
        } elseif ($section === 'nilai') {
            $grade = $student->grade;
            $this->editData = [
                'rata_rata_rapor' => $grade?->rata_rata_rapor ?? 0,
                'nilai_tka_mtk' => $grade?->nilai_tka_mtk ?? 0,
                'nilai_tka_bindo' => $grade?->nilai_tka_bindo ?? 0,
                'skor_akhir' => $grade?->skor_akhir ?? 0,
            ];
        }

        $this->showQuickEdit = true;
    }

    public function saveQuickEdit(): void
    {
        $student = Student::find($this->selectedStudentId);
        if (!$student) return;

        if ($this->editSection === 'identitas') {
            $student->update([
                'nama_lengkap' => $this->editData['nama_lengkap'],
                'nisn' => $this->editData['nisn'],
                'nik' => $this->editData['nik'],
                'no_hp' => $this->editData['no_hp'],
            ]);
        } elseif ($this->editSection === 'nilai') {
            $student->grade()->updateOrCreate(
                ['student_id' => $student->id],
                [
                    'rata_rata_rapor' => $this->editData['rata_rata_rapor'],
                    'nilai_tka_mtk' => $this->editData['nilai_tka_mtk'],
                    'nilai_tka_bindo' => $this->editData['nilai_tka_bindo'],
                    // Note: skor_akhir and nilai_tka will be handled by StudentGrade model hook
                ]
            );
        }

        $this->showQuickEdit = false;
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Data berhasil diperbarui.']);
    }

    private function calculateSkorAkhir(array $data): float
    {
        $bobotRapot = (float)(\App\Models\AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25);
        $bobotTka = (float)(\App\Models\AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75);

        $mtk = (float)($data['nilai_tka_mtk'] ?? 0);
        $bindo = (float)($data['nilai_tka_bindo'] ?? 0);
        $tkaAvg = ($mtk + $bindo) / 2;

        $rapor = (float)($data['rata_rata_rapor'] ?? 0) * ($bobotRapot / 100);
        $tka = $tkaAvg * ($bobotTka / 100);

        return $rapor + $tka;
    }

    public function exportExcel()
    {
        $query = $this->getParticipantsQuery();
        $ids = $query->pluck('students.id')->toArray();
        
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\ParticipantsExport($ids),
            'DATA_PESERTA_' . strtoupper($this->currentTab) . '_' . date('Ymd_His') . '.xlsx'
        );
    }

    protected function getParticipantsQuery(): Builder
    {
        $schoolId = auth()->user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id;
        $search = trim($this->search);

        $query = Student::query()
            ->with([
                'admissionPath:id,nama,dasar_seleksi',
                'schoolOfOrigin:id,nama',
                'deletedBy:id,name',
                'createdBy:id,name',
                'grade',
                'documents',
            ])
            ->where('school_info_id', $schoolId)
            ->whereHas('academicYear', fn (Builder $query) => $query->where('is_aktif', true));

        // Filter based on Tab
        if ($this->currentTab === 'deleted') {
            $query->onlyTrashed();
        } else {
            if ($this->currentTab === 'verified') {
                $query->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve', 'withdrawn']);
            } elseif ($this->currentTab === 'draft') {
                $query->where('status_seleksi', 'draft')
                      ->whereNotNull('admission_path_id');
            }
        }

        return $query
            ->when($this->pathFilter !== '', fn (Builder $query) => $query->where('admission_path_id', $this->pathFilter))
            ->when($this->statusFilter !== '', fn (Builder $query) => $query->where('status_seleksi', $this->statusFilter))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $like = "%{$search}%";

                    $subQuery
                        ->where('no_pendaftaran', 'like', $like)
                        ->orWhere('nama_lengkap', 'like', $like)
                        ->orWhere('status_seleksi', 'like', $like)
                        ->orWhereHas('schoolOfOrigin', fn (Builder $relationQuery) => $relationQuery->where('nama', 'like', $like))
                        ->orWhereHas('admissionPath', fn (Builder $relationQuery) => $relationQuery->where('nama', 'like', $like));
                });
            });
    }

    protected function applySorting(Builder $query): Builder
    {
        return match ($this->sortField) {
            'asal_sekolah' => $query
                ->orderBy(
                    SchoolOfOrigin::select('nama')
                        ->whereColumn('school_of_origins.id', 'students.school_of_origin_id'),
                    $this->sortDirection,
                )
                ->orderBy('students.nama_lengkap'),
            'jalur_masuk' => $query
                ->orderBy(
                    AdmissionPath::select('nama')
                        ->whereColumn('admission_paths.id', 'students.admission_path_id'),
                    $this->sortDirection,
                )
                ->orderBy('students.nama_lengkap'),
            'no_pendaftaran', 'nama_lengkap', 'status_seleksi', 'created_at' => $query
                ->orderBy("students.{$this->sortField}", $this->sortDirection)
                ->orderBy('students.id', 'desc'),
            default => $query
                ->orderBy('students.created_at', 'desc')
                ->orderBy('students.id', 'desc'),
        };
    }

    public function render()
    {
        $schoolId = auth()->user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id;

        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        $activeYearId = $activeYear?->id;

        $pathOptions = AdmissionPath::query()
            ->where('school_info_id', $schoolId)
            ->when($activeYearId, fn (Builder $query) => $query->where('academic_year_id', $activeYearId))
            ->orderBy('nama')
            ->pluck('nama', 'id');

        $statusOptions = collect([
            'draft' => 'Draft',
            'verified' => 'Verifikasi',
        ]);

        $participants = $this->applySorting($this->getParticipantsQuery())
            ->paginate($this->perPage);

        return view('livewire.frontend-participant-list', [
            'participants' => $participants,
            'pathOptions' => $pathOptions,
            'statusOptions' => $statusOptions,
        ]);
    }
}
