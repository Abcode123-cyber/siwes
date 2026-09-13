<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEvaluationTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'               => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'student_id'       => ['type' => 'BIGINT', 'unsigned' => true],
            'placement_id'     => ['type' => 'BIGINT', 'unsigned' => true],
            'supervisor_id'    => ['type' => 'BIGINT', 'unsigned' => true],
            'attendance_score' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'activity_score'   => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'total_score'      => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'remarks'          => ['type' => 'LONGTEXT', 'null' => true],
            'recommendation'   => ['type' => 'ENUM', 'constraint' => ['Excellent','Very Good','Good','Fair','Poor'], 'null' => true],
            'status'           => ['type' => 'ENUM', 'constraint' => ['Draft','Submitted','Completed'], 'default' => 'Draft'],
            'submitted_at'     => ['type' => 'DATETIME', 'null' => true],
            'completed_at'     => ['type' => 'DATETIME', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['student_id', 'placement_id']);
        $this->forge->addKey('supervisor_id');
        $this->forge->addForeignKey('student_id',    'students',    'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('placement_id',  'placements',  'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('supervisor_id', 'supervisors', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('evaluations');
    }

    public function down(): void
    {
        $this->forge->dropTable('evaluations', true);
    }
}
