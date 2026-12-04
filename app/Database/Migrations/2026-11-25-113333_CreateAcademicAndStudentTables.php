<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAcademicAndStudentTables extends Migration
{
    public function up()
    {
        // 1. Academic Years / Terms
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'school_year'  => ['type' => 'VARCHAR', 'constraint' => 20], // e.g., 2026-2027
            'semester'     => ['type' => 'ENUM', 'constraint' => ['Full Year', '1st Semester', '2nd Semester', 'Summer'], 'default' => '1st Semester'],
            'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('academic_years');

        // 2. Grade / Year Levels (Daycare to College)
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'department'   => ['type' => 'ENUM', 'constraint' => ['Daycare', 'Preschool', 'Elementary', 'Junior High', 'Senior High', 'College']],
            'level_name'   => ['type' => 'VARCHAR', 'constraint' => 50], // e.g., Daycare, Kinder, Grade 1, Grade 11, 1st Year
            'sort_order'   => ['type' => 'INT', 'constraint' => 3, 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('grade_levels');

        // 3. Strands (SHS) & Programs/Courses (College)
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'department'   => ['type' => 'ENUM', 'constraint' => ['Senior High', 'College']],
            'code'         => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true], // e.g., STEM, BSIT
            'name'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('programs');

        // 4. Class Sections
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'grade_level_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'program_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'section_name'    => ['type' => 'VARCHAR', 'constraint' => 80],
            'max_capacity'    => ['type' => 'INT', 'constraint' => 4, 'default' => 40],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('grade_level_id', 'grade_levels', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('program_id', 'programs', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('sections');

        // 5. Master Student Records
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'student_no'          => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'lrn'                 => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true], // DepEd LRN (optional for Daycare/College)
            'student_type'        => ['type' => 'ENUM', 'constraint' => ['New', 'Old', 'Transferee'], 'default' => 'New'],
            'first_name'          => ['type' => 'VARCHAR', 'constraint' => 80],
            'middle_name'         => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'last_name'           => ['type' => 'VARCHAR', 'constraint' => 80],
            'suffix'              => ['type' => 'VARCHAR', 'constraint' => 15, 'null' => true],
            'gender'              => ['type' => 'ENUM', 'constraint' => ['Male', 'Female']],
            'birth_date'          => ['type' => 'DATE'],
            'contact_no'          => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'email'               => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'address'             => ['type' => 'TEXT', 'null' => true],
            'guardian_name'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'guardian_contact'    => ['type' => 'VARCHAR', 'constraint' => 30],
            'previous_school'     => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true], // Required for Transferees
            'last_grade_completed'=> ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('students');
    }

    public function down()
    {
        $this->forge->dropTable('students');
        $this->forge->dropTable('sections');
        $this->forge->dropTable('programs');
        $this->forge->dropTable('grade_levels');
        $this->forge->dropTable('academic_years');
    }
}