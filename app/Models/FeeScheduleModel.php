<?php

namespace App\Models;

use CodeIgniter\Model;

class FeeScheduleModel extends Model
{
    protected $table         = 'fee_schedules';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'grade_level_id',
        'program_id',
        'tuition_per_unit',
        'base_tuition',
        'misc_fee',
        'other_fees',
    ];

    public function getSchedulesWithDetails()
    {
        return $this->select('fee_schedules.*, grade_levels.department, grade_levels.level_name, programs.code AS program_code')
            ->join('grade_levels', 'grade_levels.id = fee_schedules.grade_level_id')
            ->join('programs', 'programs.id = fee_schedules.program_id', 'left')
            ->orderBy('grade_levels.sort_order', 'ASC')
            ->findAll();
    }

    public function findMatchingSchedule(int $gradeLevelId, ?int $programId = null)
    {
        if ($programId) {
            $specific = $this->where('grade_level_id', $gradeLevelId)
                ->where('program_id', $programId)
                ->first();
            if ($specific) {
                return $specific;
            }
        }

        return $this->where('grade_level_id', $gradeLevelId)
            ->where('program_id', null)
            ->first();
    }
}