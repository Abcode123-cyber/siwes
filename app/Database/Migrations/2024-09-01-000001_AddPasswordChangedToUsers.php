<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class AddPasswordChangedToUsers extends Migration {
    public function up(): void {
        $this->forge->addColumn('users', [
            'password_changed' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'after'      => 'password',
            ],
        ]);
    }
    public function down(): void {
        $this->forge->dropColumn('users', 'password_changed');
    }
}