<?php namespace App\Models;
use CodeIgniter\Model;
class OrganizationModel extends Model {
    protected $table = 'organizations';
    protected $primaryKey = 'id';
    protected $allowedFields = ['department_id','organization_name','contact_person','phone','email','address','latitude','longitude','status','created_by'];
    protected $useTimestamps = true;
    public function getByDepartment(int $deptId): array {
        return $this->where('department_id',$deptId)->where('status',1)->findAll();
    }
}
