<?php

namespace App\Models;

use CodeIgniter\Model;

class AcademicYearModel extends Model
{
    protected $table         = 'academic_years';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['school_year', 'semester', 'is_active'];

    public function getActiveTerm()
    {
        return $this->where('is_active', 1)->first();
    }
}