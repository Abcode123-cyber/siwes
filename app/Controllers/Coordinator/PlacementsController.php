<?php namespace App\Controllers\Coordinator;
use App\Controllers\BaseController;
use App\Services\PlacementService;

class PlacementsController extends BaseController {
    public function __construct() { helper('siwes'); }

    private function getScope(): array {
        return model('CoordinatorModel')->getScope(currentUser()['reference_id']);
    }

    private function notif(): array {
        return [
            'notifications'        => model('NotificationModel')->getUserNotifications('coordinator', currentUser()['id']),
            'unread_notifications' => model('NotificationModel')->getUnreadCount('coordinator', currentUser()['id']),
        ];
    }

    public function index() {
        $scope  = $this->getScope();
        $deptId = $scope['department_id'];

        // Scoped students
        $studentQuery = model('StudentModel')->where('department_id', $deptId)->where('status', 1);
        if ($scope['level_id'])      $studentQuery->where('level_id',      $scope['level_id']);
        if ($scope['study_mode_id']) $studentQuery->where('study_mode_id', $scope['study_mode_id']);
        $students   = $studentQuery->findAll();
        $studentIds = array_column($students, 'id');

        // Placements for scoped students
        $placements = [];
        if (!empty($studentIds)) {
            $placements = model('PlacementModel')
                ->select('placements.*, students.surname, students.first_name, students.matric_no, organizations.organization_name, placements.created_from, placements.source_matric, placements.created_by')
                ->join('students',      'students.id = placements.student_id',           'left')
                ->join('organizations', 'organizations.id = placements.organization_id', 'left')
                ->whereIn('placements.student_id', $studentIds)
                ->orderBy('placements.created_at', 'DESC')
                ->findAll();
        }

        // Attach supervisor from supervisor_allocations
        $allocModel = model('SupervisorAllocationModel');
        foreach ($placements as &$p) {
            $alloc = $allocModel->getByStudent($p['student_id']);
            $p['supervisor_name'] = $alloc['supervisor_name'] ?? null;
        }
        unset($p);

        // Students without any placement (for new placement form)
        $placedStudentIds = array_column($placements, 'student_id');
        $unplacedStudents = array_filter($students, fn($s) => !in_array($s['id'], $placedStudentIds));

        return view('coordinator/placements/index', array_merge($this->notif(), [
            'title'            => 'Placements',
            'placements'       => $placements,
            'students'         => $students,
            'unplaced_students'=> array_values($unplacedStudents),
            'organizations'    => model('OrganizationModel')->where('department_id', $deptId)->where('status', 1)->findAll(),
            'exercises'        => model('SiwesExerciseModel')->where('status', 1)->findAll(),
            'scope'            => $scope,
        ]));
    }

    public function createPlacement() {
        $studentId = (int)$this->request->getPost('student_id');
        $orgId     = (int)$this->request->getPost('organization_id');
        $exId      = (int)$this->request->getPost('siwes_exercise_id');

        if (!$studentId || !$orgId || !$exId)
            return $this->response->setJSON(responseError('Student, organization and exercise are required.'));

        $scope   = $this->getScope();
        $student = model('StudentModel')->find($studentId);
        if (!$student || $student['department_id'] != $scope['department_id'])
            return $this->response->setJSON(responseError('Student is not in your department.'));

        // Check no existing placement
        $existing = model('PlacementModel')
            ->where('student_id', $studentId)
            ->where('siwes_exercise_id', $exId)
            ->first();
        if ($existing)
            return $this->response->setJSON(responseError('This student already has a placement for the selected exercise.'));

        return $this->response->setJSON((new PlacementService())->create([
            'student_id'        => $studentId,
            'organization_id'   => $orgId,
            'siwes_exercise_id' => $exId,
            'created_by'        => currentUser()['reference_id'],
            'created_from'      => 'manual',
            'source_matric'     => $student['matric_no'],
        ]));
    }

    public function approvePlacement(int $id) {
        $scope     = $this->getScope();
        $placement = model('PlacementModel')->find($id);
        if (!$placement) return $this->response->setJSON(responseError('Placement not found.'));
        $student = model('StudentModel')->find($placement['student_id']);
        if (!$student || $student['department_id'] != $scope['department_id'])
            return $this->response->setJSON(responseError('Access denied.'));
        return $this->response->setJSON((new PlacementService())->approve($id, currentUser()['reference_id']));
    }

    public function rejectPlacement(int $id) {
        $scope     = $this->getScope();
        $placement = model('PlacementModel')->find($id);
        if (!$placement) return $this->response->setJSON(responseError('Placement not found.'));
        $student = model('StudentModel')->find($placement['student_id']);
        if (!$student || $student['department_id'] != $scope['department_id'])
            return $this->response->setJSON(responseError('Access denied.'));
        return $this->response->setJSON((new PlacementService())->reject($id, currentUser()['reference_id']));
    }

    public function assignSupervisor(int $id) {
        return $this->response->setJSON(responseError('Supervisor assignment is managed by the administrator only.'));
    }
}