<?php namespace App\Models;
use CodeIgniter\Model;

class SupervisorModel extends Model {
    protected $table         = 'supervisors';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['full_name','staff_no','phone','email','status'];
    protected $useTimestamps = true;

    public function isStaffNoDuplicate(string $staffNo, ?int $excludeId = null): bool {
        $q = $this->where('staff_no', $staffNo);
        if ($excludeId) $q->where('id !=', $excludeId);
        return $q->countAllResults() > 0;
    }

    public function isEmailDuplicate(string $email, ?int $excludeId = null): bool {
        $q = $this->where('email', $email);
        if ($excludeId) $q->where('id !=', $excludeId);
        return $q->countAllResults() > 0;
    }
}