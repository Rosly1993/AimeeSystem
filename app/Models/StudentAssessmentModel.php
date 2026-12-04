<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentAssessmentModel extends Model
{
    protected $table         = 'student_assessments';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'enrollment_id',
        'tuition_amount',
        'misc_amount',
        'other_amount',
        'discount_amount',
        'total_amount',
        'assessed_by',
    ];
}