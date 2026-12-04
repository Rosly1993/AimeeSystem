<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEnrollmentsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'enrollment_no'    => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'student_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'academic_year_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'grade_level_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'program_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], // Required for Senior High & College
            'section_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'enrollment_type'  => ['type' => 'ENUM', 'constraint' => ['New', 'Old', 'Transferee'], 'default' => 'New'],
            'status'           => ['type' => 'ENUM', 'constraint' => ['Pending', 'Assessed', 'Enrolled', 'Cancelled'], 'default' => 'Pending'],
            'remarks'          => ['type' => 'TEXT', 'null' => true],
            'enrolled_by'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('student_id', 'students', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('academic_year_id', 'academic_years', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('grade_level_id', 'grade_levels', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('program_id', 'programs', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('section_id', 'sections', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('enrolled_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('enrollments');
    }

    public function down()
    {
        $this->forge->dropTable('enrollments');
    }
}