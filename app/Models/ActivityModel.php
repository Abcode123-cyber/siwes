<?php namespace App\Models;
use CodeIgniter\Model;
class ActivityModel extends Model {
    protected $table         = 'activities';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'student_id','placement_id','siwes_exercise_id','activity_date','title',
        'work_category_id','description','learning_outcome','status',
        'submitted_at','reviewed_at','reviewed_by','created_at','updated_at',
    ];
    protected $useTimestamps = false;

    public function getWithDetails(int $id): ?array {
        return $this->select('activities.*, work_categories.name as category_name, students.surname, students.first_name, students.matric_no, departments.name as department_name')
            ->join('work_categories','work_categories.id = activities.work_category_id','left')
            ->join('students','students.id = activities.student_id','left')
            ->join('departments','departments.id = students.department_id','left')
            ->where('activities.id',$id)->first();
    }

    public function getStudentActivities(int $studentId, array $filters = []): array {
        $q = $this->select('activities.*, work_categories.name as category_name')
            ->join('work_categories','work_categories.id = activities.work_category_id','left')
            ->where('activities.student_id',$studentId);
        if (!empty($filters['month'])) $q->where('MONTH(activity_date)',$filters['month']);
        if (!empty($filters['year']))  $q->where('YEAR(activity_date)', $filters['year']);
        if (!empty($filters['status']))$q->where('activities.status',$filters['status']);
        if (!empty($filters['category_id'])) $q->where('activities.work_category_id',$filters['category_id']);
        return $q->orderBy('activity_date','DESC')->findAll();
    }

    public function getSupervisorActivities(int $supervisorId, array $filters = []): array {
        $q = $this->select('activities.*, work_categories.name as category_name, students.surname, students.first_name, students.matric_no')
            ->join('work_categories','work_categories.id = activities.work_category_id','left')
            ->join('students','students.id = activities.student_id','left')
            ->join('placements','placements.id = activities.placement_id','left')
            ->where('placements.supervisor_id',$supervisorId);
        if (!empty($filters['student_id']))  $q->where('activities.student_id',$filters['student_id']);
        if (!empty($filters['status']))      $q->where('activities.status',$filters['status']);
        if (!empty($filters['date_from']))   $q->where('activity_date >=',$filters['date_from']);
        if (!empty($filters['date_to']))     $q->where('activity_date <=',$filters['date_to']);
        return $q->orderBy('activity_date','DESC')->findAll();
    }

    public function getDepartmentActivities(int $deptId, array $filters = []): array {
        $q = $this->select('activities.*, work_categories.name as category_name, students.surname, students.first_name, students.matric_no, levels.name as level_name, programmes.name as programme_name')
            ->join('work_categories','work_categories.id = activities.work_category_id','left')
            ->join('students','students.id = activities.student_id','left')
            ->join('levels','levels.id = students.level_id','left')
            ->join('programmes','programmes.id = students.programme_id','left')
            ->where('students.department_id',$deptId);
        if (!empty($filters['session_id']))    $q->where('students.academic_session_id',$filters['session_id']);
        if (!empty($filters['level_id']))      $q->where('students.level_id',$filters['level_id']);
        if (!empty($filters['programme_id']))  $q->where('students.programme_id',$filters['programme_id']);
        if (!empty($filters['status']))        $q->where('activities.status',$filters['status']);
        return $q->orderBy('activity_date','DESC')->findAll();
    }

    public function getInstitutionActivities(array $filters = []): array {
        $q = $this->select('activities.*, students.surname, students.first_name, students.matric_no, departments.name as department_name, faculties.name as faculty_name, work_categories.name as category_name')
            ->join('students','students.id = activities.student_id','left')
            ->join('departments','departments.id = students.department_id','left')
            ->join('faculties','faculties.id = students.faculty_id','left')
            ->join('work_categories','work_categories.id = activities.work_category_id','left');
        if (!empty($filters['faculty_id']))    $q->where('students.faculty_id',$filters['faculty_id']);
        if (!empty($filters['department_id'])) $q->where('students.department_id',$filters['department_id']);
        if (!empty($filters['status']))        $q->where('activities.status',$filters['status']);
        return $q->orderBy('activity_date','DESC')->findAll();
    }

    public function countByStatus(int $studentId): array {
        $rows = $this->select('status, COUNT(*) as cnt')->where('student_id',$studentId)->groupBy('status')->findAll();
        $result = ['Draft'=>0,'Submitted'=>0,'Reviewed'=>0,'Requires Attention'=>0,'total'=>0];
        foreach ($rows as $r) { $result[$r['status']] = (int)$r['cnt']; $result['total'] += (int)$r['cnt']; }
        return $result;
    }

    /** Students in dept who have zero submitted activities */
    public function getStudentsWithoutActivities(int $deptId): array {
        $db = \Config\Database::connect();
        return $db->table('students')
            ->select('students.id, students.surname, students.first_name, students.matric_no')
            ->where('students.department_id',$deptId)
            ->where('students.status',1)
            ->whereNotIn('students.id',
                $db->table('activities')
                   ->select('student_id')
                   ->where('status !=','Draft')
                   ->getCompiledSelect()
            )->get()->getResultArray();
    }
}
