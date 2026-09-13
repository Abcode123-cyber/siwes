<?php namespace App\Models;
use CodeIgniter\Model;
class StudentModel extends Model {
    protected $table = 'students';
    protected $primaryKey = 'id';
    protected $allowedFields = ['matric_no','surname','first_name','other_name','gender','email','phone','photo','faculty_id','department_id','programme_id','level_id','study_mode_id','academic_session_id','status'];
    protected $useTimestamps = true;
    public function getFullProfile(int $id): ?array {
        return $this->select('students.*, faculties.name as faculty_name, departments.name as department_name, programmes.name as programme_name, levels.name as level_name, study_modes.name as study_mode_name, academic_sessions.session_name')
            ->join('faculties','faculties.id = students.faculty_id','left')
            ->join('departments','departments.id = students.department_id','left')
            ->join('programmes','programmes.id = students.programme_id','left')
            ->join('levels','levels.id = students.level_id','left')
            ->join('study_modes','study_modes.id = students.study_mode_id','left')
            ->join('academic_sessions','academic_sessions.id = students.academic_session_id','left')
            ->where('students.id',$id)->first();
    }
    public function getByDepartment(int $deptId): array {
        return $this->select('students.*, levels.name as level_name, programmes.name as programme_name, academic_sessions.session_name')
            ->join('levels','levels.id = students.level_id','left')
            ->join('programmes','programmes.id = students.programme_id','left')
            ->join('academic_sessions','academic_sessions.id = students.academic_session_id','left')
            ->where('students.department_id',$deptId)->findAll();
    }
}
