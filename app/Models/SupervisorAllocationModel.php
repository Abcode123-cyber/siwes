<?php namespace App\Models;
use CodeIgniter\Model;

class SupervisorAllocationModel extends Model {
    protected $table         = 'supervisor_allocations';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['student_id','supervisor_id','allocated_by','notes','allocated_at','created_at','updated_at'];
    protected $useTimestamps = false;

    public function getByStudent(int $studentId): ?array {
        return $this->select('supervisor_allocations.*, supervisors.full_name as supervisor_name, supervisors.email as supervisor_email, supervisors.staff_no as supervisor_reg')
            ->join('supervisors','supervisors.id = supervisor_allocations.supervisor_id','left')
            ->where('student_id', $studentId)->first();
    }

    public function getBySupervisor(int $supervisorId): array {
        return $this->select('supervisor_allocations.*, students.surname, students.first_name, students.matric_no, departments.name as department_name, levels.name as level_name')
            ->join('students','students.id = supervisor_allocations.student_id','left')
            ->join('departments','departments.id = students.department_id','left')
            ->join('levels','levels.id = students.level_id','left')
            ->where('supervisor_id', $supervisorId)->findAll();
    }

    public function getAllWithDetails(array $filters = []): array {
        $q = $this->select('supervisor_allocations.*, supervisors.full_name as supervisor_name, supervisors.email as supervisor_email, supervisors.staff_no as supervisor_reg, students.surname, students.first_name, students.matric_no, departments.name as department_name, levels.name as level_name, study_modes.name as study_mode_name, academic_sessions.session_name')
            ->join('students',         'students.id = supervisor_allocations.student_id',       'left')
            ->join('supervisors',      'supervisors.id = supervisor_allocations.supervisor_id', 'left')
            ->join('departments',      'departments.id = students.department_id',               'left')
            ->join('levels',           'levels.id = students.level_id',                        'left')
            ->join('study_modes',      'study_modes.id = students.study_mode_id',              'left')
            ->join('academic_sessions','academic_sessions.id = students.academic_session_id',  'left');
        if (!empty($filters['department_id'])) $q->where('students.department_id',              $filters['department_id']);
        if (!empty($filters['level_id']))      $q->where('students.level_id',                   $filters['level_id']);
        if (!empty($filters['supervisor_id'])) $q->where('supervisor_allocations.supervisor_id',$filters['supervisor_id']);
        if (!empty($filters['session_id']))    $q->where('students.academic_session_id',        $filters['session_id']);
        return $q->orderBy('students.surname','ASC')->findAll();
    }
}