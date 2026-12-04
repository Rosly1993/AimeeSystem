<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddGradesToEnrollmentSubjects extends Migration
{
    public function up()
    {
        $fields = $this->db->getFieldNames('enrollment_subjects');
        $newCols = [];

        if (! in_array('prelim_grade', $fields)) {
            $newCols['prelim_grade'] = ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true];
        }
        if (! in_array('midterm_grade', $fields)) {
            $newCols['midterm_grade'] = ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true];
        }
        if (! in_array('final_term_grade', $fields)) {
            $newCols['final_term_grade'] = ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true];
        }
        if (! in_array('final_grade', $fields)) {
            $newCols['final_grade'] = ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true];
        }
        if (! in_array('remarks', $fields)) {
            $newCols['remarks'] = ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true];
        }

        if (! empty($newCols)) {
            $this->forge->addColumn('enrollment_subjects', $newCols);
        }
    }

    public function down()
    {
        $this->forge->dropColumn('enrollment_subjects', [
            'prelim_grade',
            'midterm_grade',
            'final_term_grade',
            'final_grade',
            'remarks',
        ]);
    }
}