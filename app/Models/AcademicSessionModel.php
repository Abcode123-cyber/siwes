<?php namespace App\Models;
use CodeIgniter\Model;
class AcademicSessionModel extends Model {
    protected $table = 'academic_sessions';
    protected $primaryKey = 'id';
    protected $allowedFields = ['session_name','is_current','status'];
    protected $useTimestamps = true;
    public function getCurrent(): ?array { return $this->where('is_current',1)->first(); }
    public function setCurrentSession(int $id): void {
        $this->db->table('academic_sessions')->update(['is_current' => 0]);
        $this->update($id, ['is_current' => 1]);
    }
}
