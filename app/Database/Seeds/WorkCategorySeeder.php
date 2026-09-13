<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class WorkCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Software Development',
            'Networking',
            'Database Administration',
            'Technical Support',
            'System Maintenance',
            'Hardware Repairs',
            'Cybersecurity',
            'Research',
            'Web Development',
            'Mobile Development',
            'Data Analysis',
            'Cloud Computing',
            'IT Project Management',
            'Documentation',
            'Quality Assurance',
        ];

        $now = date('Y-m-d H:i:s');
        foreach ($categories as $name) {
            $this->db->table('work_categories')->insert([
                'name'       => $name,
                'status'     => 1,
                'created_at' => $now,
            ]);
        }
    }
}
