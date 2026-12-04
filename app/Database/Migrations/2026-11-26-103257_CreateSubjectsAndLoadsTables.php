<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSubjectsAndLoadsTables extends Migration
{
    public function up()
    {
        // 1. Master Subject Catalog
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'subject_code'   => ['type' => 'VARCHAR', 'constraint' => 30],
            'subject_name'   => ['type' => 'VARCHAR', 'constraint' => 150],
            'units'          => ['type' => 'DECIMAL', 'constraint' => '4,1', 'default' => 3.0],
            'grade_level_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'program_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'semester'       => ['type' => 'ENUM', 'constraint' => ['Full Year', '1st Semester', '2nd Semester', 'Summer'], 'default' => '1st Semester'],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('grade_level_id', 'grade_levels', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('program_id', 'programs', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('subjects');

        // 2. Teacher Loads (Class Offerings & Faculty Assignments)
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'academic_year_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'subject_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'teacher_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'section_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'schedule'         => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true], // e.g., MWF 08:00-09:00 AM
            'room'             => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('academic_year_id', 'academic_years', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('subject_id', 'subjects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('teacher_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('section_id', 'sections', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('teacher_loads');

        // 3. Tagged Subjects per Student Enrollment
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'enrollment_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'teacher_load_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'final_grade'     => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('enrollment_id', 'enrollments', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('teacher_load_id', 'teacher_loads', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('enrollment_subjects');
    }

    public function down()
    {
        $this->forge->dropTable('enrollment_subjects');
        $this->forge->dropTable('teacher_loads');
        $this->forge->dropTable('subjects');
    }
}