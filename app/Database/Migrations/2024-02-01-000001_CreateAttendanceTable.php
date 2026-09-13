<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAttendanceTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'student_id'        => ['type' => 'BIGINT', 'unsigned' => true],
            'placement_id'      => ['type' => 'BIGINT', 'unsigned' => true],
            'siwes_exercise_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'attendance_date'   => ['type' => 'DATE'],
            'check_in_time'     => ['type' => 'TIME'],
            'latitude'          => ['type' => 'DECIMAL', 'constraint' => '10,8'],
            'longitude'         => ['type' => 'DECIMAL', 'constraint' => '11,8'],
            'accuracy'          => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true],
            'distance'          => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'attendance_photo'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'            => ['type' => 'ENUM', 'constraint' => ['Present', 'Rejected'], 'default' => 'Present'],
            'rejection_reason'  => ['type' => 'TEXT', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['student_id', 'attendance_date']);
        $this->forge->addKey('placement_id');
        $this->forge->addKey('siwes_exercise_id');
        $this->forge->addKey('attendance_date');
        $this->forge->addForeignKey('student_id', 'students', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('placement_id', 'placements', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('siwes_exercise_id', 'siwes_exercises', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('attendance');
    }

    public function down(): void
    {
        $this->forge->dropTable('attendance', true);
    }
}
