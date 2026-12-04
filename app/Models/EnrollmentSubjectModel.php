<?php

namespace App\Models;

use CodeIgniter\Model;

class EnrollmentSubjectModel extends Model
{
    protected $table         = 'enrollment_subjects';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'enrollment_id',
        'teacher_load_id',
        'final_grade',
    ];

    public function getTaggedByEnrollment(int $enrollmentId)
    {
        return $this->select('
                enrollment_subjects.*,
                teacher_loads.schedule,
                teacher_loads.room,
                subjects.subject_code,
                subjects.subject_name,
                subjects.units,
                users.full_name AS teacher_name
            ')
            ->join('teacher_loads', 'teacher_loads.id = enrollment_subjects.teacher_load_id')
            ->join('subjects', 'subjects.id = teacher_loads.subject_id')
            ->join('users', 'users.id = teacher_loads.teacher_id', 'left')
            ->where('enrollment_subjects.enrollment_id', $enrollmentId)
            ->orderBy('subjects.subject_code', 'ASC')
            ->findAll();
    }
}