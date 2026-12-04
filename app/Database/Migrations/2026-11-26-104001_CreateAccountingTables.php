<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAccountingTables extends Migration
{
    public function up()
    {
        // 1. Standard Fee Schedules per Grade Level / Program
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'grade_level_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'program_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'tuition_per_unit'=> ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00], // Used for College/SHS per-unit calculation
            'base_tuition'    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00], // Flat tuition for Daycare/Basic Ed
            'misc_fee'        => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'other_fees'      => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);$this->forge->addForeignKey('grade_level_id', 'grade_levels', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('program_id', 'programs', 'id', 'SET NULL', 'CASCADE');$this->forge->createTable('fee_schedules');

        // 2. Student Billing / Assessment per Enrollment
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'enrollment_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'unique' => true],
            'tuition_amount' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'misc_amount'    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'other_amount'   => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'discount_amount'=> ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'total_amount'   => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'assessed_by'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);$this->forge->addForeignKey('enrollment_id', 'enrollments', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('assessed_by', 'users', 'id', 'SET NULL', 'CASCADE');$this->forge->createTable('student_assessments');

        // 3. Payment Transactions (Cashier / Official Receipts)
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'or_number'      => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'enrollment_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'amount_paid'    => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'payment_method' => ['type' => 'ENUM', 'constraint' => ['Cash', 'GCash', 'Bank Transfer', 'Check'], 'default' => 'Cash'],
            'reference_no'   => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'payment_date'   => ['type' => 'DATE'],
            'remarks'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'received_by'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);$this->forge->addForeignKey('enrollment_id', 'enrollments', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('received_by', 'users', 'id', 'SET NULL', 'CASCADE');$this->forge->createTable('payments');
    }

    public function down()
    {
        $this->forge->dropTable('payments');
        $this->forge->dropTable('student_assessments');$this->forge->dropTable('fee_schedules');
    }
}