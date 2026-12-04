<?php

namespace App\Models;

use CodeIgniter\Model;

class TeacherLoadModel extends Model
{
    protected $table         = 'teacher_loads';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'academic_year_id',
        'subject_id',
        'teacher_id',
        'section_id',
        'schedule',
        'room',
    ];

    public function getLoadsWithDetails(?int $academicYearId = null, ?int $teacherId = null)
    {
        $builder = $this->select('
                teacher_loads.*,
                academic_years.school_year,
                academic_years.semester,
                subjects.subject_code,
                subjects.subject_name,
                subjects.units,
                subjects.grade_level_id,
                subjects.program_id,
                grade_levels.department,
                grade_levels.level_name,
                programs.code AS program_code,
                users.full_name AS teacher_name,
                sections.section_name
            ')
            ->join('academic_years', 'academic_years.id = teacher_loads.academic_year_id')
            ->join('subjects', 'subjects.id = teacher_loads.subject_id')
            ->join('grade_levels', 'grade_levels.id = subjects.grade_level_id')
            ->join('programs', 'programs.id = subjects.program_id', 'left')
            ->join('users', 'users.id = teacher_loads.teacher_id', 'left')
            ->join('sections', 'sections.id = teacher_loads.section_id', 'left')
            ->orderBy('teacher_loads.id', 'DESC');

        if ($academicYearId) {
            $builder->where('teacher_loads.academic_year_id', $academicYearId);
        }

        if ($teacherId) {
            $builder->where('teacher_loads.teacher_id', $teacherId);
        }

        return $builder->findAll();
    }
}