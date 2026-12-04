<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AccountingSeeder extends Seeder
{
    public function run()
    {
        // 1. Seed default Accounting Staff account
        if ($this->db->table('users')->where('username', 'accounting')->countAllResults() === 0) {
            $this->db->table('users')->insert([
                'username'   => 'accounting',
                'full_name'  => 'Campus Cashier / Accounting',
                'email'      => 'accounting@aimeesystem.test',
                'password'   => password_hash('accounting123', PASSWORD_DEFAULT),
                'role'       => 'accounting',
                'is_active'  => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        // 2. Seed sample Fee Schedules for all Grade Levels
        $levels = $this->db->table('grade_levels')->get()->getResultArray();
        foreach ($levels as $lvl) {
            $exists = $this->db->table('fee_schedules')
                ->where('grade_level_id', $lvl['id'])
                ->where('program_id', null)
                ->countAllResults();

            if ($exists === 0) {
                $isCollege = $lvl['department'] === 'College';
                $isSHS     = $lvl['department'] === 'Senior High';

                $this->db->table('fee_schedules')->insert([
                    'grade_level_id'   => $lvl['id'],
                    'program_id'       => null,
                    'tuition_per_unit' => $isCollege ? 650.00 : 0.00,
                    'base_tuition'     => $isCollege ? 0.00 : ($isSHS ? 8500.00 : 6500.00),
                    'misc_fee'         => $isCollege ? 3200.00 : 2000.00,
                    'other_fees'       => $isCollege ? 1500.00 : 800.00,
                    'created_at'       => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }
}