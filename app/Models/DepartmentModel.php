<?php namespace App\Models;
use CodeIgniter\Model;
class DepartmentModel extends Model {
    protected $table = 'departments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['faculty_id','name','code','status'];
    protected $useTimestamps = true;
    public function getWithFaculty(): array {
        return $this->select('departments.*, faculties.name as faculty_name, faculties.code as faculty_code')
            ->join('faculties','faculties.id = departments.faculty_id')
            ->orderBy('departments.name','ASC')->findAll();
    }
}
