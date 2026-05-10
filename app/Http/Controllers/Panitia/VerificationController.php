<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\AdmissionPath;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerificationController extends Controller
{
    public function index(Request $request)
    {
        $activeTab = $request->get('tab', 'verifikasi');
        $search = $request->get('search');
        $pathFilter = $request->get('path_id');
        $activeYear = AcademicYear::where('is_aktif', true)->first();

        // 1. Get Paths for Filter and Quota Info
        $paths = AdmissionPath::when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->withCount(['students as accepted_count' => function ($query) {
                $query->where('status_seleksi', 'accepted');
            }])
            ->get();

        // 2. Get all ranked student IDs for each path to determine ranking numbers
        $pathRankings = [];
        $relevantPathIds = $pathFilter ? [$pathFilter] : $paths->pluck('id')->toArray();
        
        foreach ($relevantPathIds as $pId) {
            $pathObj = AdmissionPath::find($pId);
            if (!$pathObj) continue;

            $allSortedQuery = Student::where('admission_path_id', $pId)
                ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve']);

            if ($pathObj->dasar_seleksi === 'nilai') {
                $allSortedQuery->leftJoin('student_grades', 'students.id', '=', 'student_grades.student_id')
                    ->orderByRaw('student_grades.skor_akhir IS NULL ASC, student_grades.skor_akhir DESC')
                    ->orderBy('students.created_at', 'ASC')
                    ->select('students.id');
            } else {
                $allSortedQuery->orderByRaw('jarak_sekolah_meter IS NULL ASC, jarak_sekolah_meter ASC')
                    ->orderBy('students.created_at', 'ASC')
                    ->select('students.id');
            }
            
            $pathRankings[$pId] = $allSortedQuery->pluck('id')->toArray();
        }

        // 3. Build Main Query for Display
        $query = Student::query()
            ->with(['admissionPath', 'grade'])
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->when($search, function ($q) use ($search) {
                $q->where(function($sub) use ($search) {
                    $sub->where('nama_lengkap', 'like', '%' . $search . '%')
                        ->orWhere('nisn', 'like', '%' . $search . '%')
                        ->orWhere('no_pendaftaran', 'like', '%' . $search . '%');
                });
            })
            ->when($pathFilter, fn($q) => $q->where('admission_path_id', $pathFilter));

        if ($activeTab === 'verifikasi') {
            $query->where('status_seleksi', 'verified');
        } else {
            $query->where('status_seleksi', 'accepted');
        }

        // Apply Sorting
        if ($pathFilter) {
            $pathObj = AdmissionPath::find($pathFilter);
            if ($pathObj->dasar_seleksi === 'nilai') {
                $query->leftJoin('student_grades', 'students.id', '=', 'student_grades.student_id')
                    ->orderByRaw('student_grades.skor_akhir IS NULL ASC, student_grades.skor_akhir DESC')
                    ->orderBy('students.created_at', 'ASC')
                    ->select('students.*');
            } else {
                $query->orderByRaw('jarak_sekolah_meter IS NULL ASC, jarak_sekolah_meter ASC')
                    ->orderBy('students.created_at', 'ASC')
                    ->select('students.*');
            }
        } else {
            $query->orderBy('admission_path_id')->latest();
        }

        $students = $query->paginate(20)->withQueryString();

        // Append ranking data
        $students->getCollection()->transform(function ($student) use ($pathRankings) {
            $allIds = $pathRankings[$student->admission_path_id] ?? [];
            $rankIndex = array_search($student->id, $allIds);
            $student->rank_number = $rankIndex !== false ? $rankIndex + 1 : '-';
            return $student;
        });

        return view('panitia.verification.index', [
            'students' => $students,
            'paths' => $paths,
            'activeTab' => $activeTab,
            'pathFilter' => $pathFilter,
            'search' => $search
        ]);
    }

    public function verify(Request $request, Student $student)
    {
        $status = $request->get('status');
        
        if ($status === 'accepted') {
            if (!$this->checkQuotaAvailable($student->admission_path_id, 1)) {
                return back()->with('error', 'Gagal memverifikasi: Kuota jalur ' . $student->admissionPath->nama . ' telah penuh.');
            }
        }

        $student->update(['status_seleksi' => $status]);
        return back()->with('success', 'Status ' . $student->nama_lengkap . ' berhasil diperbarui menjadi ' . strtoupper($status));
    }

    public function bulkVerify(Request $request)
    {
        $studentIds = $request->get('student_ids');
        if (empty($studentIds)) {
            return back()->with('error', 'Pilih minimal satu siswa untuk diverifikasi.');
        }

        $students = Student::whereIn('id', $studentIds)->get();
        $groupedByPath = $students->groupBy('admission_path_id');

        DB::beginTransaction();
        try {
            foreach ($groupedByPath as $pathId => $pathStudents) {
                $countToAccept = $pathStudents->count();
                if (!$this->checkQuotaAvailable($pathId, $countToAccept)) {
                    $path = AdmissionPath::find($pathId);
                    DB::rollBack();
                    return back()->with('error', 'Verifikasi massal gagal: Kuota jalur ' . $path->nama . ' tidak mencukupi.');
                }
            }

            Student::whereIn('id', $studentIds)->update(['status_seleksi' => 'accepted']);
            DB::commit();

            return back()->with('success', count($studentIds) . ' siswa berhasil diverifikasi secara massal.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    private function checkQuotaAvailable($pathId, $additionalCount = 1)
    {
        $path = AdmissionPath::findOrFail($pathId);
        if (!$path->kuota || $path->kuota <= 0) return true;

        $activeYear = AcademicYear::where('is_aktif', true)->first();
        $currentlyAccepted = Student::where('admission_path_id', $pathId)
            ->where('status_seleksi', 'accepted')
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->count();

        return ($currentlyAccepted + $additionalCount) <= $path->kuota;
    }
}
