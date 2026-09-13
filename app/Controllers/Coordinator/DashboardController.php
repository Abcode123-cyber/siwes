<?php namespace App\Controllers\Coordinator;
use App\Controllers\BaseController;

class DashboardController extends BaseController {
    public function __construct() { helper('siwes'); }

    private function getScope(): array {
        return model('CoordinatorModel')->getScope(currentUser()['reference_id']);
    }

    public function index() {
        $scope  = $this->getScope();
        $deptId = $scope['department_id'];

        $studentQuery = model('StudentModel')->where('department_id', $deptId);
        if ($scope['level_id'])      $studentQuery->where('level_id',      $scope['level_id']);
        if ($scope['study_mode_id']) $studentQuery->where('study_mode_id', $scope['study_mode_id']);
        $students   = $studentQuery->findAll();
        $studentIds = array_column($students, 'id');

        $exercise = model('SiwesExerciseModel')->getActive();

        $pendingRequests = !empty($studentIds)
            ? model('OrganizationRequestModel')->whereIn('student_id',$studentIds)->where('status','Pending')->countAllResults()
            : 0;

        $evalCount = !empty($studentIds)
            ? model('EvaluationModel')->whereIn('student_id',$studentIds)->where('status','Completed')->countAllResults()
            : 0;

        $data = [
            'title'                => 'Coordinator Dashboard',
            'department'           => model('DepartmentModel')->find($deptId),
            'scope'                => $scope,
            'scope_level'          => $scope['level_id']      ? model('LevelModel')->find($scope['level_id'])          : null,
            'scope_mode'           => $scope['study_mode_id'] ? model('StudyModeModel')->find($scope['study_mode_id']) : null,
            'total_students'       => count($students),
            'pending_requests'     => $pendingRequests,
            'approved_placements'  => !empty($studentIds) ? model('PlacementModel')->whereIn('student_id',$studentIds)->where('status','Approved')->countAllResults() : 0,
            'total_organizations'  => model('OrganizationModel')->where('department_id',$deptId)->countAllResults(),
            'current_exercise'     => $exercise,
            'completed_evals'      => $evalCount,
            'reports_link'         => '/coordinator/reports',
            'notifications'        => model('NotificationModel')->getUserNotifications('coordinator', currentUser()['id']),
            'unread_notifications' => model('NotificationModel')->getUnreadCount('coordinator', currentUser()['id']),
        ];

        return view('coordinator/dashboard', $data);
    }
}