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
        'prelim_grade',
        'midterm_grade',
        'final_term_grade',
        'final_grade',
        'remarks',
    ];

    public function getTaggedByEnrollment(int $enrollmentId): array
    {
        return $this->select('
                enrollment_subjects.*,
                teacher_loads.schedule,
                teacher_loads.room,
                rooms.room_code,
                rooms.room_name,
                subjects.subject_code,
                subjects.subject_name,
                subjects.units,
                users.full_name AS teacher_name
            ')
            ->join('teacher_loads', 'teacher_loads.id = enrollment_subjects.teacher_load_id')
            ->join('subjects', 'subjects.id = teacher_loads.subject_id')
            ->join('rooms', 'rooms.id = teacher_loads.room_id', 'left')
            ->join('users', 'users.id = teacher_loads.teacher_id', 'left')
            ->where('enrollment_subjects.enrollment_id', $enrollmentId)
            ->orderBy('subjects.subject_code', 'ASC')
            ->findAll();
    }

    public function getRosterByLoad(int $teacherLoadId): array
    {
        return $this->select('
                enrollment_subjects.*,
                enrollments.enrollment_no,
                enrollments.status AS enrollment_status,
                students.student_no,
                students.first_name,
                students.last_name,
                students.middle_name
            ')
            ->join('enrollments', 'enrollments.id = enrollment_subjects.enrollment_id')
            ->join('students', 'students.id = enrollments.student_id')
            ->where('enrollment_subjects.teacher_load_id', $teacherLoadId)
            ->where('enrollments.status !=', 'Cancelled')
            ->orderBy('students.last_name', 'ASC')
            ->orderBy('students.first_name', 'ASC')
            ->findAll();
    }
}