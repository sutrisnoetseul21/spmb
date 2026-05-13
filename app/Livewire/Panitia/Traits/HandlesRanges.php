<?php
namespace App\Livewire\Panitia\Traits;

use App\Models\DistanceRange;
use App\Models\ScoreRange;
use App\Models\AcademicYear;
use App\Models\SchoolInfo;
use Illuminate\Support\Facades\Auth;

trait HandlesRanges
{
    public $showRangeModal = false;
    public $rangeType; // 'distance' or 'score'
    public $rangeId;
    public $range_name, $range_min, $range_max;

    public function openRangeModal($type, $id = null)
    {
        $this->rangeType = $type;
        $this->rangeId = $id;

        if ($id) {
            $model = $type == 'distance' ? DistanceRange::find($id) : ScoreRange::find($id);
            $this->range_name = $model->name;
            $this->range_min = ($type == 'distance') ? $model->min_distance : $model->min_score;
            $this->range_max = ($type == 'distance') ? $model->max_distance : $model->max_score;
        } else {
            $this->reset(['range_name', 'range_min', 'range_max']);
        }
        $this->showRangeModal = true;
    }

    public function saveRange()
    {
        $this->validate([
            'range_name' => 'required',
            'range_min' => 'nullable|numeric',
            'range_max' => 'nullable|numeric',
        ]);

        $activeYear = AcademicYear::where('is_aktif', true)->first();
        $schoolId = Auth::user()->school_info_id ?? SchoolInfo::first()?->id;

        if ($this->rangeType == 'distance') {
            DistanceRange::updateOrCreate(
                ['id' => $this->rangeId],
                [
                    'name' => $this->range_name, 
                    'min_distance' => $this->range_min, 
                    'max_distance' => $this->range_max,
                    'school_info_id' => $schoolId,
                    'academic_year_id' => $activeYear?->id
                ]
            );
        } else {
            ScoreRange::updateOrCreate(
                ['id' => $this->rangeId],
                [
                    'name' => $this->range_name, 
                    'min_score' => $this->range_min, 
                    'max_score' => $this->range_max,
                    'school_info_id' => $schoolId,
                    'academic_year_id' => $activeYear?->id
                ]
            );
        }

        $this->showRangeModal = false;
        session()->flash('success', 'Range berhasil disimpan.');
    }

    public function deleteRange($type, $id)
    {
        if ($type == 'distance') {
            DistanceRange::find($id)->delete();
        } else {
            ScoreRange::find($id)->delete();
        }
        session()->flash('success', 'Range berhasil dihapus.');
    }
}
