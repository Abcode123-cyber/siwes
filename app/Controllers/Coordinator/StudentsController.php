<?php namespace App\Controllers\Coordinator;
use App\Controllers\BaseController;
use App\Services\StudentService;

class StudentsController extends BaseController {
    public function __construct() { helper('siwes'); }

    private function getScope(): array {
        return model('CoordinatorModel')->getScope(currentUser()['reference_id']);
    }

    public function index() {
        $scope  = $this->getScope();
        $deptId = $scope['department_id'];

        $q = model('StudentModel')
            ->select('students.*, levels.name as level_name, programmes.name as programme_name, academic_sessions.session_name, study_modes.name as study_mode_name')
            ->join('levels','levels.id=students.level_id','left')
            ->join('programmes','programmes.id=students.programme_id','left')
            ->join('academic_sessions','academic_sessions.id=students.academic_session_id','left')
            ->join('study_modes','study_modes.id=students.study_mode_id','left')
            ->where('students.department_id', $deptId);
        if ($scope['level_id'])      $q->where('students.level_id',      $scope['level_id']);
        if ($scope['study_mode_id']) $q->where('students.study_mode_id', $scope['study_mode_id']);

        return view('coordinator/students/index', [
            'title'       => 'Department Students',
            'students'    => $q->findAll(),
            'department'  => model('DepartmentModel')->find($deptId),
            'scope'       => $scope,
            'levels'      => model('LevelModel')->where('status',1)->orderBy('level_order')->findAll(),
            'programmes'  => model('ProgrammeModel')->where('department_id',$deptId)->findAll(),
            'study_modes' => model('StudyModeModel')->where('status',1)->findAll(),
            'sessions'    => model('AcademicSessionModel')->where('status',1)->findAll(),
            'faculties'   => model('FacultyModel')->where('status',1)->findAll(),
            'notifications'        => model('NotificationModel')->getUserNotifications('coordinator',currentUser()['id']),
            'unread_notifications' => model('NotificationModel')->getUnreadCount('coordinator',currentUser()['id']),
        ]);
    }

    public function view(int $id) {
        $scope   = $this->getScope();
        $deptId  = $scope['department_id'];
        $student = model('StudentModel')->getFullProfile($id);
        if (!$student || $student['department_id'] != $deptId)
            return redirect()->to('/coordinator/students')->with('error','Access denied.');
        // Extra scope check
        if ($scope['level_id'] && $student['level_id'] != $scope['level_id'])
            return redirect()->to('/coordinator/students')->with('error','Access denied.');
        if ($scope['study_mode_id'] && $student['study_mode_id'] != $scope['study_mode_id'])
            return redirect()->to('/coordinator/students')->with('error','Access denied.');
        return view('coordinator/students/profile', [
            'title'     => 'Student Profile',
            'student'   => $student,
            'placement' => model('PlacementModel')->getStudentApprovedPlacement($id),
            'notifications'        => model('NotificationModel')->getUserNotifications('coordinator',currentUser()['id']),
            'unread_notifications' => model('NotificationModel')->getUnreadCount('coordinator',currentUser()['id']),
        ]);
    }

    public function saveStudent() {
        $scope  = $this->getScope();
        $deptId = $scope['department_id'];
        $id     = $this->request->getPost('id');
        $data   = [
            'matric_no'          => $this->request->getPost('matric_no'),
            'surname'            => $this->request->getPost('surname'),
            'first_name'         => $this->request->getPost('first_name'),
            'other_name'         => $this->request->getPost('other_name'),
            'email'              => $this->request->getPost('email'),
            'phone'              => $this->request->getPost('phone'),
            'faculty_id'         => model('DepartmentModel')->find($deptId)['faculty_id'],
            'department_id'      => $deptId,
            'programme_id'       => $this->request->getPost('programme_id'),
            'level_id'           => $scope['level_id'] ?: $this->request->getPost('level_id'),
            'study_mode_id'      => $scope['study_mode_id'] ?: $this->request->getPost('study_mode_id'),
            'academic_session_id'=> $this->request->getPost('academic_session_id'),
            'status'             => 1,
            'updated_at'         => date('Y-m-d H:i:s'),
        ];
        $result = $id
            ? (model('StudentModel')->update($id,$data) ? responseSuccess('Student updated.') : responseError('Update failed.'))
            : (new StudentService())->create(array_merge($data, ['created_at' => date('Y-m-d H:i:s')]));
        return $this->response->setJSON($result);
    }

    public function importStudents() {
        $scope  = $this->getScope();
        $file   = $this->request->getFile('import_file');
        if (!$file || !$file->isValid()) return $this->response->setJSON(responseError('Invalid file.'));
        $sessionId = $this->request->getPost('session_id');
        $rows = [];
        $handle  = fopen($file->getTempName(), 'r');
        $bom     = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") rewind($handle);
        $headers = array_map('trim', fgetcsv($handle));
        while (($row = fgetcsv($handle)) !== false) {
            $r = array_combine($headers, array_map('trim', $row));
            $r['department_id'] = $scope['department_id'];
            if ($scope['level_id'])      $r['level_id']      = $scope['level_id'];
            if ($scope['study_mode_id']) $r['study_mode_id'] = $scope['study_mode_id'];
            $rows[] = $r;
        }
        fclose($handle);
        return $this->response->setJSON((new StudentService())->importFromArray($rows, $sessionId));
    }
}