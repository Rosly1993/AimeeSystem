<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRoomsAndScheduleFields extends Migration
{
    public function up()
    {
        // 1. Master Rooms Table
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'room_code'  => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'room_name'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'room_type'  => ['type' => 'ENUM', 'constraint' => ['Lecture Room', 'Computer Lab', 'Science Lab', 'Daycare / Playroom', 'Gym / Court'], 'default' => 'Lecture Room'],
            'capacity'   => ['type' => 'INT', 'constraint' => 4, 'default' => 40],
            'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('rooms');

        // 2. Add structured scheduling columns to teacher_loads
        $this->forge->addColumn('teacher_loads', [
            'room_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'section_id',
            ],
            'days' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
                'after'      => 'room_id', // e.g., MWF, TTH, M-F, SAT
            ],
            'start_time' => [
                'type'  => 'TIME',
                'null'  => true,
                'after' => 'days',
            ],
            'end_time' => [
                'type'  => 'TIME',
                'null'  => true,
                'after' => 'start_time',
            ],
        ]);

        $this->forge->addForeignKey('room_id', 'rooms', 'id', 'SET NULL', 'CASCADE');
        $this->forge->processIndexes('teacher_loads');

        // 3. Seed starter campus rooms
        $now = date('Y-m-d H:i:s');
        $this->db->table('rooms')->insertBatch([
            ['room_code' => 'RM-101',  'room_name' => 'Room 101 (Main Building)', 'room_type' => 'Lecture Room',       'capacity' => 40, 'is_active' => 1, 'created_at' => $now],
            ['room_code' => 'RM-102',  'room_name' => 'Room 102 (Main Building)', 'room_type' => 'Lecture Room',       'capacity' => 40, 'is_active' => 1, 'created_at' => $now],
            ['room_code' => 'CLAB-1',  'room_name' => 'Computer Laboratory 1',    'room_type' => 'Computer Lab',       'capacity' => 35, 'is_active' => 1, 'created_at' => $now],
            ['room_code' => 'SLAB-1',  'room_name' => 'Science Laboratory 1',     'room_type' => 'Science Lab',        'capacity' => 35, 'is_active' => 1, 'created_at' => $now],
            ['room_code' => 'DC-PLAY', 'room_name' => 'Daycare Activity Room',    'room_type' => 'Daycare / Playroom', 'capacity' => 25, 'is_active' => 1, 'created_at' => $now],
        ]);
    }

    public function down()
    {
        $this->forge->dropForeignKey('teacher_loads', 'teacher_loads_room_id_foreign');
        $this->forge->dropColumn('teacher_loads', ['room_id', 'days', 'start_time', 'end_time']);
        $this->forge->dropTable('rooms');
    }
}