<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AcademicSeeder extends Seeder
{
    public function run()
    {
        // 1. Academic Years
        $this->db->table('academic_years')->insertBatch([
            ['school_year' => '2026-2027', 'semester' => '1st Semester', 'is_active' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['school_year' => '2026-2027', 'semester' => '2nd Semester', 'is_active' => 0, 'created_at' => date('Y-m-d H:i:s')],
        ]);

        // 2. Grade Levels (Daycare to College)
        $levels = [
            ['department' => 'Daycare',     'level_name' => 'Daycare',          'sort_order' => 1],
            ['department' => 'Preschool',   'level_name' => 'Nursery',          'sort_order' => 2],
            ['department' => 'Preschool',   'level_name' => 'Kindergarten',     'sort_order' => 3],
            ['department' => 'Elementary',  'level_name' => 'Grade 1',          'sort_order' => 4],
            ['department' => 'Elementary',  'level_name' => 'Grade 2',          'sort_order' => 5],
            ['department' => 'Elementary',  'level_name' => 'Grade 3',          'sort_order' => 6],
            ['department' => 'Elementary',  'level_name' => 'Grade 4',          'sort_order' => 7],
            ['department' => 'Elementary',  'level_name' => 'Grade 5',          'sort_order' => 8],
            ['department' => 'Elementary',  'level_name' => 'Grade 6',          'sort_order' => 9],
            ['department' => 'Junior High', 'level_name' => 'Grade 7',          'sort_order' => 10],
            ['department' => 'Junior High', 'level_name' => 'Grade 8',          'sort_order' => 11],
            ['department' => 'Junior High', 'level_name' => 'Grade 9',          'sort_order' => 12],
            ['department' => 'Junior High', 'level_name' => 'Grade 10',         'sort_order' => 13],
            ['department' => 'Senior High', 'level_name' => 'Grade 11',         'sort_order' => 14],
            ['department' => 'Senior High', 'level_name' => 'Grade 12',         'sort_order' => 15],
            ['department' => 'College',     'level_name' => '1st Year College', 'sort_order' => 16],
            ['department' => 'College',     'level_name' => '2nd Year College', 'sort_order' => 17],
            ['department' => 'College',     'level_name' => '3rd Year College', 'sort_order' => 18],
            ['department' => 'College',     'level_name' => '4th Year College', 'sort_order' => 19],
        ];
        $this->db->table('grade_levels')->insertBatch($levels);

        // 3. SHS Strands & College Programs
        $programs = [
            ['department' => 'Senior High', 'code' => 'STEM',  'name' => 'Science, Technology, Engineering, and Mathematics', 'is_active' => 1],
            ['department' => 'Senior High', 'code' => 'ABM',   'name' => 'Accountancy, Business, and Management',             'is_active' => 1],
            ['department' => 'Senior High', 'code' => 'HUMSS', 'name' => 'Humanities and Social Sciences',                    'is_active' => 1],
            ['department' => 'College',     'code' => 'BSIT',  'name' => 'Bachelor of Science in Information Technology',     'is_active' => 1],
            ['department' => 'College',     'code' => 'BSBA',  'name' => 'Bachelor of Science in Business Administration',    'is_active' => 1],
            ['department' => 'College',     'code' => 'BSED',  'name' => 'Bachelor of Secondary Education',                   'is_active' => 1],
        ];
        $this->db->table('programs')->insertBatch($programs);
    }
}