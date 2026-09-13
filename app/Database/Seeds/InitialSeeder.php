<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        // Default admin
        $adminId = $this->db->table('administrators')->insert([
            'full_name'  => 'System Administrator',
            'email'      => 'admin@siwes.edu.ng',
            'phone'      => '08000000000',
            'status'     => 1,
            'created_at' => $now,
        ]) ? $this->db->insertID() : 1;

        $this->db->table('users')->insert([
            'username'     => 'admin',
            'email'        => 'admin@siwes.edu.ng',
            'password'     => password_hash('Admin@1234', PASSWORD_DEFAULT),
            'user_type'    => 'admin',
            'reference_id' => $adminId,
            'is_active'    => 1,
            'created_at'   => $now,
        ]);

        // Default settings
        $settings = [
            ['setting_key' => 'institution_name',             'setting_value' => 'Federal Polytechnic SIWES Unit'],
            ['setting_key' => 'institution_logo',             'setting_value' => ''],
            ['setting_key' => 'system_email',                 'setting_value' => 'siwes@institution.edu.ng'],
            ['setting_key' => 'attendance_radius',            'setting_value' => '100'],
            ['setting_key' => 'attendance_start_time',        'setting_value' => '07:00:00'],
            ['setting_key' => 'attendance_end_time',          'setting_value' => '10:00:00'],
            ['setting_key' => 'session_timeout_minutes',      'setting_value' => '30'],
            ['setting_key' => 'session_expiry_warning_minutes','setting_value' => '5'],
        ];
        foreach ($settings as $s) {
            $s['updated_at'] = $now;
            $this->db->table('settings')->insert($s);
        }

        // Sample academic structure
        $this->db->table('faculties')->insert(['name' => 'Institute of Technology', 'code' => 'IT', 'status' => 1, 'created_at' => $now]);
        $facultyId = $this->db->insertID();

        $this->db->table('departments')->insert(['faculty_id' => $facultyId, 'name' => 'Computer Science', 'code' => 'CSC', 'status' => 1, 'created_at' => $now]);

        $this->db->table('levels')->insertBatch([
            ['name' => 'ND I',   'level_order' => 1, 'status' => 1],
            ['name' => 'ND II',  'level_order' => 2, 'status' => 1],
            ['name' => 'HND I',  'level_order' => 3, 'status' => 1],
            ['name' => 'HND II', 'level_order' => 4, 'status' => 1],
        ]);

        $this->db->table('study_modes')->insertBatch([
            ['name' => 'Full Time', 'code' => 'FT', 'status' => 1],
            ['name' => 'Part Time', 'code' => 'PT', 'status' => 1],
            ['name' => 'ODFeL',     'code' => 'OD', 'status' => 1],
        ]);

        $this->db->table('academic_sessions')->insert([
            'session_name' => '2025/2026', 'is_current' => 1, 'status' => 1, 'created_at' => $now,
        ]);
    }
}
