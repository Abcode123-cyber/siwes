<?php namespace App\Models;

use CodeIgniter\Model;

class AttendanceModel extends Model
{
    protected $table         = 'attendance';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'student_id', 'placement_id', 'siwes_exercise_id',
        'attendance_date', 'check_in_time', 'latitude', 'longitude',
        'accuracy', 'distance', 'attendance_photo', 'status',
        'rejection_reason', 'created_at',
    ];
    protected $useTimestamps = false;

    /** Check if student already marked attendance today */
    public function getTodayAttendance(int $studentId): ?array
    {
        return $this->where('student_id', $studentId)
                    ->where('attendance_date', date('Y-m-d'))
                    ->first();
    }

    /** Full attendance record with joins */
    public function getFullRecord(int $id): ?array
    {
        return $this->select('attendance.*, students.surname, students.first_name, students.matric_no, organizations.organization_name')
                    ->join('students', 'students.id = attendance.student_id', 'left')
                    ->join('placements', 'placements.id = attendance.placement_id', 'left')
                    ->join('organizations', 'organizations.id = placements.organization_id', 'left')
                    ->where('attendance.id', $id)->first();
    }

    /** Student attendance history with optional month/year filter */
    public function getStudentHistory(int $studentId, ?int $month = null, ?int $year = null): array
    {
        $q = $this->where('student_id', $studentId);
        if ($year)  $q->where('YEAR(attendance_date)',  $year);
        if ($month) $q->where('MONTH(attendance_date)', $month);
        return $q->orderBy('attendance_date', 'DESC')->findAll();
    }

    /** Count present days for a student in a given exercise */
    public function countPresent(int $studentId, int $exerciseId): int
    {
        return $this->where('student_id', $studentId)
                    ->where('siwes_exercise_id', $exerciseId)
                    ->where('status', 'Present')
                    ->countAllResults();
    }

    /** Attendance for all students under a supervisor's placements */
    public function getSupervisorAttendance(int $supervisorId, ?string $dateFrom = null, ?string $dateTo = null, ?int $studentId = null): array
    {
        $q = $this->select('attendance.*, students.surname, students.first_name, students.matric_no, organizations.organization_name')
                  ->join('students',     'students.id = attendance.student_id', 'left')
                  ->join('placements',   'placements.id = attendance.placement_id', 'left')
                  ->join('organizations','organizations.id = placements.organization_id', 'left')
                  ->where('placements.supervisor_id', $supervisorId);
        if ($studentId) $q->where('attendance.student_id', $studentId);
        if ($dateFrom)  $q->where('attendance.attendance_date >=', $dateFrom);
        if ($dateTo)    $q->where('attendance.attendance_date <=', $dateTo);
        return $q->orderBy('attendance.attendance_date', 'DESC')->findAll();
    }

    /** Attendance for all students in a department */
    public function getDepartmentAttendance(int $deptId, array $filters = []): array
    {
        $q = $this->select('attendance.*, students.surname, students.first_name, students.matric_no, students.level_id, organizations.organization_name, levels.name as level_name, programmes.name as programme_name')
                  ->join('students',     'students.id = attendance.student_id', 'left')
                  ->join('placements',   'placements.id = attendance.placement_id', 'left')
                  ->join('organizations','organizations.id = placements.organization_id', 'left')
                  ->join('levels',       'levels.id = students.level_id', 'left')
                  ->join('programmes',   'programmes.id = students.programme_id', 'left')
                  ->where('students.department_id', $deptId);
        if (!empty($filters['session_id']))      $q->where('students.academic_session_id', $filters['session_id']);
        if (!empty($filters['level_id']))         $q->where('students.level_id', $filters['level_id']);
        if (!empty($filters['programme_id']))     $q->where('students.programme_id', $filters['programme_id']);
        if (!empty($filters['organization_id']))  $q->where('placements.organization_id', $filters['organization_id']);
        return $q->orderBy('attendance.attendance_date', 'DESC')->findAll();
    }

    /** Institution-wide attendance (admin) */
    public function getInstitutionAttendance(array $filters = []): array
    {
        $q = $this->select('attendance.*, students.surname, students.first_name, students.matric_no, departments.name as department_name, faculties.name as faculty_name, organizations.organization_name')
                  ->join('students',     'students.id = attendance.student_id', 'left')
                  ->join('departments',  'departments.id = students.department_id', 'left')
                  ->join('faculties',    'faculties.id = students.faculty_id', 'left')
                  ->join('placements',   'placements.id = attendance.placement_id', 'left')
                  ->join('organizations','organizations.id = placements.organization_id', 'left');
        if (!empty($filters['faculty_id']))       $q->where('students.faculty_id', $filters['faculty_id']);
        if (!empty($filters['department_id']))    $q->where('students.department_id', $filters['department_id']);
        if (!empty($filters['session_id']))       $q->where('students.academic_session_id', $filters['session_id']);
        if (!empty($filters['organization_id']))  $q->where('placements.organization_id', $filters['organization_id']);
        if (!empty($filters['date_from']))        $q->where('attendance.attendance_date >=', $filters['date_from']);
        if (!empty($filters['date_to']))          $q->where('attendance.attendance_date <=', $filters['date_to']);
        return $q->orderBy('attendance.attendance_date', 'DESC')->findAll();
    }

    /** Daily summary counts */
    public function getDailySummary(?string $date = null): array
    {
        $date = $date ?? date('Y-m-d');
        return $this->select('COUNT(*) as total, SUM(status="Present") as present, SUM(status="Rejected") as rejected')
                    ->where('attendance_date', $date)->first() ?? [];
    }

    /** Students in dept who marked attendance on a specific date */
    public function getDeptPresentOnDate(int $deptId, string $date): array
    {
        return $this->select('attendance.student_id')
                    ->join('students', 'students.id = attendance.student_id', 'left')
                    ->where('students.department_id', $deptId)
                    ->where('attendance.attendance_date', $date)
                    ->where('attendance.status', 'Present')
                    ->findAll();
    }
}
