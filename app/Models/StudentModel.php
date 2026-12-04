<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table         = 'students';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'user_id',
        'student_no',
        'lrn',
        'student_type',
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'gender',
        'birth_date',
        'contact_no',
        'email',
        'address',
        'guardian_name',
        'guardian_contact',
        'previous_school',
        'last_grade_completed',
    ];

    public function generateStudentNo(): string
    {
        $year  = date('Y');
        $count = $this->like('student_no', $year . '-', 'after')->countAllResults() + 1;
        return sprintf('%s-%05d', $year, $count);
    }
}