<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDocumentRequestsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'request_no'       => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'student_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'document_type'    => ['type' => 'ENUM', 'constraint' => ['Copy of Grades', 'Transcript of Records (TOR)', 'Diploma', 'Certificate of Enrollment', 'Good Moral Certificate']],
            'purpose'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'copies'           => ['type' => 'INT', 'constraint' => 2, 'default' => 1],
            'proof_of_payment' => ['type' => 'VARCHAR', 'constraint' => 255],
            'payment_ref_no'   => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'status'           => ['type' => 'ENUM', 'constraint' => ['Pending Verification', 'Processing', 'Ready for Pickup', 'Released', 'Rejected'], 'default' => 'Pending Verification'],
            'registrar_remarks'=> ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'processed_by'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'released_at'      => ['type' => 'DATETIME', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('student_id', 'students', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('processed_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('document_requests');
    }

    public function down()
    {
        $this->forge->dropTable('document_requests');
    }
}