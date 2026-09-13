<?php namespace App\Models;
use CodeIgniter\Model;
class PlacementModel extends Model {
    protected $table = 'placements';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'student_id','organization_id','supervisor_id','siwes_exercise_id',
        'status','remarks','reviewed_by','reviewed_at',
        'created_by','created_from','source_matric',
        'created_at','updated_at'
    ];
    protected $useTimestamps = true;
    public function getFullPlacement(int $id): ?array {
        return $this->select('placements.*, students.surname, students.first_name, students.matric_no, organizations.organization_name, supervisors.full_name as supervisor_name, siwes_exercises.exercise_name, departments.name as department_name, departments.id as department_id')
            ->join('students','students.id = placements.student_id','left')
            ->join('organizations','organizations.id = placements.organization_id','left')
            ->join('supervisors','supervisors.id = placements.supervisor_id','left')
            ->join('siwes_exercises','siwes_exercises.id = placements.siwes_exercise_id','left')
            ->join('departments','departments.id = students.department_id','left')
            ->where('placements.id',$id)->first();
    }
    public function getByDepartment(int $deptId): array {
        return $this->select('placements.*, students.surname, students.first_name, students.matric_no, organizations.organization_name, supervisors.full_name as supervisor_name')
            ->join('students','students.id = placements.student_id','left')
            ->join('organizations','organizations.id = placements.organization_id','left')
            ->join('supervisors','supervisors.id = placements.supervisor_id','left')
            ->where('students.department_id',$deptId)->findAll();
    }
    public function getStudentActivePlacement(int $studentId, int $exerciseId): ?array {
        return $this->where('student_id',$studentId)->where('siwes_exercise_id',$exerciseId)->whereIn('status',['Pending','Approved'])->first();
    }
    public function getStudentApprovedPlacement(int $studentId): ?array {
        return $this->select('placements.*, organizations.organization_name, organizations.latitude, organizations.longitude, organizations.address, supervisors.full_name as supervisor_name, supervisors.email as supervisor_email, supervisors.phone as supervisor_phone')
            ->join('organizations','organizations.id = placements.organization_id','left')
            ->join('supervisors','supervisors.id = placements.supervisor_id','left')
            ->where('placements.student_id',$studentId)->where('placements.status','Approved')->first();
    }
}
