<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TermSeeder extends Seeder
{
    public function run()
    {
        $terms = [
            ['school_year' => '2026-2027', 'semester' => 'Full Year', 'is_active' => 0],
            ['school_year' => '2026-2027', 'semester' => 'Summer',    'is_active' => 0],
        ];

        foreach ($terms as $term) {
            $exists = $this->db->table('academic_years')
                ->where('school_year', $term['school_year'])
                ->where('semester', $term['semester'])
                ->countAllResults();

            if ($exists === 0) {
                $term['created_at'] = date('Y-m-d H:i:s');
                $this->db->table('academic_years')->insert($term);
            }
        }
    }
}