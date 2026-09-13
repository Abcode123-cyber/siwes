<?php namespace App\Models;
use CodeIgniter\Model;
class ProgrammeModel extends Model {
    protected $table = 'programmes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['department_id','name','code','status'];
    protected $useTimestamps = true;
    public function getWithDepartment(): array {
        return $this->select('programmes.*, departments.name as department_name')
            ->join('departments','departments.id = programmes.department_id')
            ->orderBy('programmes.name','ASC')->findAll();
    }
}
