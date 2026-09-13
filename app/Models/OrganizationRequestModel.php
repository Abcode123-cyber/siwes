<?php namespace App\Models;
use CodeIgniter\Model;
class OrganizationRequestModel extends Model {
    protected $table = 'organization_requests';
    protected $primaryKey = 'id';
    protected $allowedFields = ['student_id','organization_name','contact_person','phone','email','address','latitude','longitude','status','remarks','reviewed_by','reviewed_at'];
    protected $useTimestamps = true;
    public function getWithStudent(int $requestId): ?array {
        return $this->select('organization_requests.*, students.surname, students.first_name, students.matric_no, departments.name as department_name')
            ->join('students','students.id = organization_requests.student_id','left')
            ->join('departments','departments.id = students.department_id','left')
            ->where('organization_requests.id',$requestId)->first();
    }
    public function getPendingByDepartment(int $deptId): array {
        return $this->select('organization_requests.*, students.surname, students.first_name, students.matric_no')
            ->join('students','students.id = organization_requests.student_id','left')
            ->where('students.department_id',$deptId)
            ->where('organization_requests.status','Pending')->findAll();
    }
}
