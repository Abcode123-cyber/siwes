<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateOrganizationLocationTokens extends Migration {
    public function up(): void {
        $this->forge->addField([
            'id'                => ['type'=>'BIGINT','unsigned'=>true,'auto_increment'=>true],
            'token'             => ['type'=>'VARCHAR','constraint'=>64],
            'organization_id'   => ['type'=>'BIGINT','unsigned'=>true,'null'=>true],
            'organization_name' => ['type'=>'VARCHAR','constraint'=>255],
            'lat'               => ['type'=>'DECIMAL','constraint'=>'10,7','null'=>true],
            'lng'               => ['type'=>'DECIMAL','constraint'=>'10,7','null'=>true],
            'is_used'           => ['type'=>'TINYINT','constraint'=>1,'default'=>0],
            'expires_at'        => ['type'=>'DATETIME','null'=>true],
            'created_by'        => ['type'=>'BIGINT','unsigned'=>true,'null'=>true],
            'created_at'        => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('token');
        $this->forge->createTable('organization_location_tokens');
    }
    public function down(): void {
        $this->forge->dropTable('organization_location_tokens', true);
    }
}