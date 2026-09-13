<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class AddLevelModeToCoordinators extends Migration {
    public function up(): void {
        $this->forge->addColumn('coordinators', [
            'level_id'      => ['type'=>'BIGINT','unsigned'=>true,'null'=>true,'after'=>'department_id'],
            'study_mode_id' => ['type'=>'BIGINT','unsigned'=>true,'null'=>true,'after'=>'level_id'],
        ]);
    }
    public function down(): void {
        $this->forge->dropColumn('coordinators', ['level_id','study_mode_id']);
    }
}