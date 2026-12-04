<?php

namespace App\Models;

use CodeIgniter\Model;

class GradeLevelModel extends Model
{
    protected $table         = 'grade_levels';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['department', 'level_name', 'sort_order'];
}