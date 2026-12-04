<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMultiRoleClearanceToDocumentRequests extends Migration
{
    public function up()
    {
        $this->forge->addColumn('document_requests', [
            'teacher_clearance' => [
                'type'       => 'ENUM',
                'constraint' => ['Pending', 'Approved', 'Hold'],
                'default'    => 'Pending',
                'after'      => 'payment_ref_no',
            ],
            'teacher_remarks' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'teacher_clearance',
            ],
            'teacher_cleared_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'teacher_remarks',
            ],
            'accounting_clearance' => [
                'type'       => 'ENUM',
                'constraint' => ['Pending', 'Approved', 'Hold'],
                'default'    => 'Pending',
                'after'      => 'teacher_cleared_by',
            ],
            'accounting_remarks' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'accounting_clearance',
            ],
            'accounting_cleared_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'accounting_remarks',
            ],
            'registrar_clearance' => [
                'type'       => 'ENUM',
                'constraint' => ['Pending', 'Approved', 'Hold'],
                'default'    => 'Pending',
                'after'      => 'accounting_cleared_by',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('document_requests', [
            'teacher_clearance',
            'teacher_remarks',
            'teacher_cleared_by',
            'accounting_clearance',
            'accounting_remarks',
            'accounting_cleared_by',
            'registrar_clearance',
        ]);
    }
}