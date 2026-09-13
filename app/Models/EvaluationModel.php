<?php namespace App\Models;

use CodeIgniter\Model;

class EvaluationModel extends Model
{
    protected $table         = 'evaluations';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'student_id','placement_id','supervisor_id',
        'attendance_score','activity_score','total_score',
        'remarks','recommendation','status',
        'submitted_at','completed_at','created_at','updated_at',
    ];
    protected $useTimestamps = false;

    public function getForStudent(int $studentId): ?array {
        return $this->select('evaluations.*, supervisors.full_name as supervisor_name')
            ->join('supervisors','supervisors.id = evaluations.supervisor_id','left')
            ->where('evaluations.student_id',$studentId)->first();
    }

    public function getWithDetails(int $id): ?array {
        return $this->select('evaluations.*, supervisors.full_name as supervisor_name, students.surname, students.first_name, students.matric_no, departments.name as department_name, organizations.organization_name')
            ->join('supervisors','supervisors.id = evaluations.supervisor_id','left')
            ->join('students','students.id = evaluations.student_id','left')
            ->join('departments','departments.id = students.department_id','left')
            ->join('placements','placements.id = evaluations.placement_id','left')
            ->join('organizations','organizations.id = placements.organization_id','left')
            ->where('evaluations.id',$id)->first();
    }

    public function getSupervisorEvaluations(int $supervisorId): array {
        return $this->select('evaluations.*, students.surname, students.first_name, students.matric_no')
            ->join('students','students.id = evaluations.student_id','left')
            ->where('evaluations.supervisor_id',$supervisorId)
            ->orderBy('evaluations.created_at','DESC')->findAll();
    }

    public function getDepartmentEvaluations(int $deptId): array {
        return $this->select('evaluations.*, students.surname, students.first_name, students.matric_no, supervisors.full_name as supervisor_name, organizations.organization_name')
            ->join('students','students.id = evaluations.student_id','left')
            ->join('supervisors','supervisors.id = evaluations.supervisor_id','left')
            ->join('placements','placements.id = evaluations.placement_id','left')
            ->join('organizations','organizations.id = placements.organization_id','left')
            ->where('students.department_id',$deptId)
            ->orderBy('evaluations.created_at','DESC')->findAll();
    }

    public function getInstitutionEvaluations(array $filters = []): array {
        $q = $this->select('evaluations.*, students.surname, students.first_name, students.matric_no, departments.name as department_name, faculties.name as faculty_name, supervisors.full_name as supervisor_name, organizations.organization_name')
            ->join('students','students.id = evaluations.student_id','left')
            ->join('departments','departments.id = students.department_id','left')
            ->join('faculties','faculties.id = students.faculty_id','left')
            ->join('supervisors','supervisors.id = evaluations.supervisor_id','left')
            ->join('placements','placements.id = evaluations.placement_id','left')
            ->join('organizations','organizations.id = placements.organization_id','left');
        if (!empty($filters['faculty_id']))    $q->where('students.faculty_id',$filters['faculty_id']);
        if (!empty($filters['department_id'])) $q->where('students.department_id',$filters['department_id']);
        if (!empty($filters['status']))        $q->where('evaluations.status',$filters['status']);
        return $q->orderBy('evaluations.created_at','DESC')->findAll();
    }

    public function getRecommendationDistribution(): array {
        return $this->select('recommendation, COUNT(*) as cnt')
            ->whereIn('status',['Submitted','Completed'])
            ->where('recommendation IS NOT NULL', null, false)
            ->groupBy('recommendation')->findAll();
    }
}
