<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateActivityTables extends Migration
{
    public function up(): void
    {
        // ── work_categories ──────────────────────────────────────────────
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'status'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('work_categories');

        // ── activities ───────────────────────────────────────────────────
        $this->forge->addField([
            'id'                => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'student_id'        => ['type' => 'BIGINT', 'unsigned' => true],
            'placement_id'      => ['type' => 'BIGINT', 'unsigned' => true],
            'siwes_exercise_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'activity_date'     => ['type' => 'DATE'],
            'title'             => ['type' => 'VARCHAR', 'constraint' => 255],
            'work_category_id'  => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'description'       => ['type' => 'LONGTEXT'],
            'learning_outcome'  => ['type' => 'LONGTEXT', 'null' => true],
            'status'            => ['type' => 'ENUM', 'constraint' => ['Draft','Submitted','Reviewed','Requires Attention'], 'default' => 'Draft'],
            'submitted_at'      => ['type' => 'DATETIME', 'null' => true],
            'reviewed_at'       => ['type' => 'DATETIME', 'null' => true],
            'reviewed_by'       => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('student_id');
        $this->forge->addKey('placement_id');
        $this->forge->addKey('activity_date');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('student_id',        'students',       'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('placement_id',      'placements',     'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('siwes_exercise_id', 'siwes_exercises','id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('work_category_id',  'work_categories','id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('activities');

        // ── activity_files ───────────────────────────────────────────────
        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'activity_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'file_name'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'file_path'   => ['type' => 'VARCHAR', 'constraint' => 500],
            'file_type'   => ['type' => 'ENUM', 'constraint' => ['image','video']],
            'file_size'   => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'mime_type'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('activity_id');
        $this->forge->addForeignKey('activity_id', 'activities', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('activity_files');

        // ── feedback ─────────────────────────────────────────────────────
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'activity_id'   => ['type' => 'BIGINT', 'unsigned' => true],
            'supervisor_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'student_id'    => ['type' => 'BIGINT', 'unsigned' => true],
            'feedback_type' => ['type' => 'ENUM', 'constraint' => ['Comment','Recommendation','Clarification']],
            'feedback_text' => ['type' => 'LONGTEXT'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('activity_id');
        $this->forge->addKey('student_id');
        $this->forge->addForeignKey('activity_id',   'activities',  'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('supervisor_id',  'supervisors', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('student_id',     'students',    'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('feedback');
    }

    public function down(): void
    {
        $this->forge->dropTable('feedback',       true);
        $this->forge->dropTable('activity_files', true);
        $this->forge->dropTable('activities',     true);
        $this->forge->dropTable('work_categories',true);
    }
}
