<?php

namespace App\Models;

use CodeIgniter\Model;

class SectionModel extends Model
{
    protected $table         = 'sections';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['grade_level_id', 'program_id', 'section_name', 'max_capacity'];
}