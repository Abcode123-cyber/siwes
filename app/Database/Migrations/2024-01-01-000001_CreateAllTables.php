<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAllTables extends Migration
{
    public function up(): void
    {
        // 1. faculties
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'code'       => ['type' => 'VARCHAR', 'constraint' => 20],
            'status'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('faculties');

        // 2. departments
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'faculty_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'code'       => ['type' => 'VARCHAR', 'constraint' => 20],
            'status'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('faculty_id', 'faculties', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('departments');

        // 3. programmes
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'department_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 150],
            'code'          => ['type' => 'VARCHAR', 'constraint' => 20],
            'status'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('department_id', 'departments', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('programmes');

        // 4. levels
        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'level_order' => ['type' => 'INT', 'default' => 0],
            'status'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('levels');

        // 5. study_modes
        $this->forge->addField([
            'id'     => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'name'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'code'   => ['type' => 'VARCHAR', 'constraint' => 20],
            'status' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('study_modes');

        // 6. academic_sessions
        $this->forge->addField([
            'id'           => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'session_name' => ['type' => 'VARCHAR', 'constraint' => 50],
            'is_current'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'status'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('academic_sessions');

        // 7. administrators
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'full_name'  => ['type' => 'VARCHAR', 'constraint' => 150],
            'phone'      => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'status'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('administrators');

        // 8. coordinators
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'department_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'full_name'     => ['type' => 'VARCHAR', 'constraint' => 150],
            'phone'         => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'status'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('department_id', 'departments', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('coordinators');

        // 9. supervisors
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'full_name'  => ['type' => 'VARCHAR', 'constraint' => 150],
            'staff_no'   => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'phone'      => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'status'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('supervisors');

        // 10. students
        $this->forge->addField([
            'id'                  => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'matric_no'           => ['type' => 'VARCHAR', 'constraint' => 100],
            'surname'             => ['type' => 'VARCHAR', 'constraint' => 100],
            'first_name'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'other_name'          => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'gender'              => ['type' => 'ENUM', 'constraint' => ['Male', 'Female'], 'null' => true],
            'email'               => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'phone'               => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'photo'               => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'faculty_id'          => ['type' => 'BIGINT', 'unsigned' => true],
            'department_id'       => ['type' => 'BIGINT', 'unsigned' => true],
            'programme_id'        => ['type' => 'BIGINT', 'unsigned' => true],
            'level_id'            => ['type' => 'BIGINT', 'unsigned' => true],
            'study_mode_id'       => ['type' => 'BIGINT', 'unsigned' => true],
            'academic_session_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'status'              => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('matric_no');
        $this->forge->addKey('department_id');
        $this->forge->addKey('programme_id');
        $this->forge->addKey('academic_session_id');
        $this->forge->addForeignKey('faculty_id', 'faculties', 'id');
        $this->forge->addForeignKey('department_id', 'departments', 'id');
        $this->forge->addForeignKey('programme_id', 'programmes', 'id');
        $this->forge->addForeignKey('level_id', 'levels', 'id');
        $this->forge->addForeignKey('study_mode_id', 'study_modes', 'id');
        $this->forge->addForeignKey('academic_session_id', 'academic_sessions', 'id');
        $this->forge->createTable('students');

        // 11. users
        $this->forge->addField([
            'id'           => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'username'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'password'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'user_type'    => ['type' => 'ENUM', 'constraint' => ['admin', 'coordinator', 'supervisor', 'student']],
            'reference_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'last_login'   => ['type' => 'DATETIME', 'null' => true],
            'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('username');
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users');

        // 12. siwes_exercises
        $this->forge->addField([
            'id'                  => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'exercise_name'       => ['type' => 'VARCHAR', 'constraint' => 200],
            'academic_session_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'start_date'          => ['type' => 'DATE'],
            'end_date'            => ['type' => 'DATE'],
            'attendance_radius'   => ['type' => 'INT', 'default' => 100],
            'status'              => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('academic_session_id', 'academic_sessions', 'id');
        $this->forge->createTable('siwes_exercises');

        // 13. siwes_exercise_levels
        $this->forge->addField([
            'id'                => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'siwes_exercise_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'level_id'          => ['type' => 'BIGINT', 'unsigned' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('siwes_exercise_id', 'siwes_exercises', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('level_id', 'levels', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('siwes_exercise_levels');

        // 14. organizations
        $this->forge->addField([
            'id'                => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'department_id'     => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'organization_name' => ['type' => 'VARCHAR', 'constraint' => 200],
            'contact_person'    => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'phone'             => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'email'             => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'address'           => ['type' => 'TEXT', 'null' => true],
            'latitude'          => ['type' => 'DECIMAL', 'constraint' => '10,8', 'null' => true],
            'longitude'         => ['type' => 'DECIMAL', 'constraint' => '11,8', 'null' => true],
            'status'            => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_by'        => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('organizations');

        // 15. organization_requests
        $this->forge->addField([
            'id'                => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'student_id'        => ['type' => 'BIGINT', 'unsigned' => true],
            'organization_name' => ['type' => 'VARCHAR', 'constraint' => 200],
            'contact_person'    => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'phone'             => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'email'             => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'address'           => ['type' => 'TEXT', 'null' => true],
            'latitude'          => ['type' => 'DECIMAL', 'constraint' => '10,8', 'null' => true],
            'longitude'         => ['type' => 'DECIMAL', 'constraint' => '11,8', 'null' => true],
            'status'            => ['type' => 'ENUM', 'constraint' => ['Pending', 'Approved', 'Rejected'], 'default' => 'Pending'],
            'remarks'           => ['type' => 'TEXT', 'null' => true],
            'reviewed_by'       => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'reviewed_at'       => ['type' => 'DATETIME', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('student_id', 'students', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('organization_requests');

        // 16. placements
        $this->forge->addField([
            'id'                   => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'student_id'           => ['type' => 'BIGINT', 'unsigned' => true],
            'organization_id'      => ['type' => 'BIGINT', 'unsigned' => true],
            'supervisor_id'        => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'siwes_exercise_id'    => ['type' => 'BIGINT', 'unsigned' => true],
            'placement_start_date' => ['type' => 'DATE', 'null' => true],
            'placement_end_date'   => ['type' => 'DATE', 'null' => true],
            'status'               => ['type' => 'ENUM', 'constraint' => ['Pending', 'Approved', 'Rejected', 'Completed'], 'default' => 'Pending'],
            'approved_by'          => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'approved_at'          => ['type' => 'DATETIME', 'null' => true],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
            'updated_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('student_id');
        $this->forge->addKey('organization_id');
        $this->forge->addKey('supervisor_id');
        $this->forge->addForeignKey('student_id', 'students', 'id');
        $this->forge->addForeignKey('organization_id', 'organizations', 'id');
        $this->forge->addForeignKey('siwes_exercise_id', 'siwes_exercises', 'id');
        $this->forge->createTable('placements');

        // 17. notifications
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'user_type'  => ['type' => 'VARCHAR', 'constraint' => 50],
            'user_id'    => ['type' => 'BIGINT', 'unsigned' => true],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'message'    => ['type' => 'LONGTEXT'],
            'is_read'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('notifications');

        // 18. audit_logs
        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'user_type'   => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'user_id'     => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'action'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'description' => ['type' => 'LONGTEXT', 'null' => true],
            'ip_address'  => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('audit_logs');

        // 19. settings
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'setting_key'   => ['type' => 'VARCHAR', 'constraint' => 150],
            'setting_value' => ['type' => 'LONGTEXT', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('setting_key');
        $this->forge->createTable('settings');
    }

    public function down(): void
    {
        $this->forge->dropTable('settings', true);
        $this->forge->dropTable('audit_logs', true);
        $this->forge->dropTable('notifications', true);
        $this->forge->dropTable('placements', true);
        $this->forge->dropTable('organization_requests', true);
        $this->forge->dropTable('organizations', true);
        $this->forge->dropTable('siwes_exercise_levels', true);
        $this->forge->dropTable('siwes_exercises', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('students', true);
        $this->forge->dropTable('supervisors', true);
        $this->forge->dropTable('coordinators', true);
        $this->forge->dropTable('administrators', true);
        $this->forge->dropTable('academic_sessions', true);
        $this->forge->dropTable('study_modes', true);
        $this->forge->dropTable('levels', true);
        $this->forge->dropTable('programmes', true);
        $this->forge->dropTable('departments', true);
        $this->forge->dropTable('faculties', true);
    }
}
