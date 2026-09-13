<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateSupervisorAllocations extends Migration {
    public function up(): void {
        $this->forge->addField([
            'id'           => ['type'=>'BIGINT','unsigned'=>true,'auto_increment'=>true],
            'student_id'   => ['type'=>'BIGINT','unsigned'=>true],
            'supervisor_id'=> ['type'=>'BIGINT','unsigned'=>true],
            'allocated_by' => ['type'=>'BIGINT','unsigned'=>true,'null'=>true],
            'notes'        => ['type'=>'TEXT','null'=>true],
            'allocated_at' => ['type'=>'DATETIME','null'=>true],
            'created_at'   => ['type'=>'DATETIME','null'=>true],
            'updated_at'   => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('student_id');
        $this->forge->addKey('supervisor_id');
        $this->forge->addForeignKey('student_id',    'students',    'id','CASCADE','CASCADE');
        $this->forge->addForeignKey('supervisor_id', 'supervisors', 'id','CASCADE','CASCADE');
        $this->forge->createTable('supervisor_allocations');
    }
    public function down(): void {
        $this->forge->dropTable('supervisor_allocations', true);
    }
}