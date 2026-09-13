<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class AddCreatedFromToPlacements extends Migration {
    public function up(): void {
        $this->forge->addColumn('placements', [
            'created_by'   => ['type'=>'BIGINT','unsigned'=>true,'null'=>true,'after'=>'status'],
            'created_from' => ['type'=>'VARCHAR','constraint'=>50,'null'=>true,'after'=>'created_by'],
            'source_matric'=> ['type'=>'VARCHAR','constraint'=>100,'null'=>true,'after'=>'created_from'],
        ]);
    }
    public function down(): void {
        $this->forge->dropColumn('placements', ['created_by','created_from','source_matric']);
    }
}