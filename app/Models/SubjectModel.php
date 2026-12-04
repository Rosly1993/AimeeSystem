<?php

namespace App\Models;

use CodeIgniter\Model;

class SubjectModel extends Model
{
    protected $table         = 'subjects';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'subject_code',
        'subject_name',
        'units',
        'grade_level_id',
        'program_id',
        'semester',
    ];

    public function getSubjectsWithLevel()
    {
        return $this->select('subjects.*, grade_levels.department, grade_levels.level_name, programs.code AS program_code')
            ->join('grade_levels', 'grade_levels.id = subjects.grade_level_id')
            ->join('programs', 'programs.id = subjects.program_id', 'left')
            ->orderBy('grade_levels.sort_order', 'ASC')
            ->orderBy('subjects.subject_code', 'ASC')
            ->findAll();
    }
}