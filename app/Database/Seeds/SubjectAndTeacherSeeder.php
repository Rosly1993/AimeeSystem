<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SubjectAndTeacherSeeder extends Seeder
{
    public function run()
    {
        // 1. Seed 2 Sample Teachers if not present
        $teachers = [
            ['username' => 'prof.santos', 'full_name' => 'Prof. Maria Santos', 'email' => 'santos@aimeesystem.test', 'role' => 'teacher'],
            ['username' => 'prof.reyes',  'full_name' => 'Engr. Carlo Reyes',  'email' => 'reyes@aimeesystem.test',  'role' => 'teacher'],
        ];

        foreach ($teachers as $t) {
            if ($this->db->table('users')->where('username', $t['username'])->countAllResults() === 0) {
                $t['password']   = password_hash('teacher123', PASSWORD_DEFAULT);
                $t['is_active']  = 1;
                $t['created_at'] = date('Y-m-d H:i:s');
                $this->db->table('users')->insert($t);
            }
        }

        // Lookup IDs
        $daycare = $this->db->table('grade_levels')->where('level_name', 'Daycare')->get()->getRowArray();
        $grade11 = $this->db->table('grade_levels')->where('level_name', 'Grade 11')->get()->getRowArray();
        $col1st  = $this->db->table('grade_levels')->where('level_name', '1st Year College')->get()->getRowArray();
        $stem    = $this->db->table('programs')->where('code', 'STEM')->get()->getRowArray();
        $bsit    = $this->db->table('programs')->where('code', 'BSIT')->get()->getRowArray();

        $subjects = [];

        if ($daycare) {
            $subjects[] = ['subject_code' => 'DC-PLAY', 'subject_name' => 'Early Childhood Play & Socialization', 'units' => 1.0, 'grade_level_id' => $daycare['id'], 'program_id' => null, 'semester' => 'Full Year'];
            $subjects[] = ['subject_code' => 'DC-NUM',  'subject_name' => 'Basic Shapes, Colors & Numbers',      'units' => 1.0, 'grade_level_id' => $daycare['id'], 'program_id' => null, 'semester' => 'Full Year'];
        }

        if ($grade11 && $stem) {
            $subjects[] = ['subject_code' => 'GEN-MATH', 'subject_name' => 'General Mathematics',      'units' => 4.0, 'grade_level_id' => $grade11['id'], 'program_id' => $stem['id'], 'semester' => '1st Semester'];
            $subjects[] = ['subject_code' => 'PRE-CALC', 'subject_name' => 'Pre-Calculus',             'units' => 4.0, 'grade_level_id' => $grade11['id'], 'program_id' => $stem['id'], 'semester' => '1st Semester'];
        }

        if ($col1st && $bsit) {
            $subjects[] = ['subject_code' => 'IT-101', 'subject_name' => 'Introduction to Computing',   'units' => 3.0, 'grade_level_id' => $col1st['id'], 'program_id' => $bsit['id'], 'semester' => '1st Semester'];
            $subjects[] = ['subject_code' => 'IT-102', 'subject_name' => 'Computer Programming 1',      'units' => 3.0, 'grade_level_id' => $col1st['id'], 'program_id' => $bsit['id'], 'semester' => '1st Semester'];
            $subjects[] = ['subject_code' => 'GE-101', 'subject_name' => 'Understanding the Self',      'units' => 3.0, 'grade_level_id' => $col1st['id'], 'program_id' => $bsit['id'], 'semester' => '1st Semester'];
        }

        if (! empty($subjects)) {
            $this->db->table('subjects')->insertBatch($subjects);
        }
    }
}