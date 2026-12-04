<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEnrollmentIdToDocumentRequests extends Migration
{
    public function up()
    {
        $this->forge->addColumn('document_requests', [
            'enrollment_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'student_id',
            ],
        ]);

        $this->forge->addForeignKey('enrollment_id', 'enrollments', 'id', 'SET NULL', 'CASCADE');
        $this->forge->processIndexes('document_requests');
    }

    public function down()
    {
        $this->forge->dropForeignKey('document_requests', 'document_requests_enrollment_id_foreign');
        $this->forge->dropColumn('document_requests', 'enrollment_id');
    }
}