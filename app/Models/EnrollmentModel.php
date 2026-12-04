<?php

namespace App\Models;

use CodeIgniter\Model;

class EnrollmentModel extends Model
{
    protected $table         = 'enrollments';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'enrollment_no',
        'student_id',
        'academic_year_id',
        'grade_level_id',
        'program_id',
        'section_id',
        'enrollment_type',
        'status',
        'remarks',
        'enrolled_by',
    ];

    public function generateEnrollmentNo(): string
    {
        $prefix = 'ENR-' . date('Y') . '-';
        $count  = $this->like('enrollment_no', $prefix, 'after')->countAllResults() + 1;
        return sprintf('%s%05d', $prefix, $count);
    }

    public function getEnrollmentsWithDetails(?string $search = null, ?string $status = null, ?int $academicYearId = null)
    {
        $builder = $this->select('
                enrollments.*,
                students.student_no,
                students.lrn,
                students.first_name,
                students.middle_name,
                students.last_name,
                academic_years.school_year,
                academic_years.semester,
                grade_levels.department,
                grade_levels.level_name,
                programs.code AS program_code,
                sections.section_name
            ')
            ->join('students', 'students.id = enrollments.student_id')
            ->join('academic_years', 'academic_years.id = enrollments.academic_year_id')
            ->join('grade_levels', 'grade_levels.id = enrollments.grade_level_id')
            ->join('programs', 'programs.id = enrollments.program_id', 'left')
            ->join('sections', 'sections.id = enrollments.section_id', 'left')
            ->orderBy('enrollments.id', 'DESC');

        if ($academicYearId) {
            $builder->where('enrollments.academic_year_id', $academicYearId);
        }

        if ($status && in_array($status, ['Pending', 'Assessed', 'Enrolled', 'Cancelled'])) {
            $builder->where('enrollments.status', $status);
        }

        if ($search) {
            $builder->groupStart()
                ->like('enrollments.enrollment_no', $search)
                ->orLike('students.student_no', $search)
                ->orLike('students.first_name', $search)
                ->orLike('students.last_name', $search)
                ->groupEnd();
        }

        return $builder;
    }
}