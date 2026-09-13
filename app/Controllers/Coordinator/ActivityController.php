<?php namespace App\Controllers\Coordinator;

use App\Controllers\BaseController;
use App\Services\ActivityService;
use App\Models\ActivityModel;

class ActivityController extends BaseController {
    public function __construct() { helper('siwes'); }

    private function getScope(): array {
        return model('CoordinatorModel')->getScope(currentUser()['reference_id']);
    }

    private function notif(): array {
        return [
            'notifications'        => model('NotificationModel')->getUserNotifications('coordinator',currentUser()['id']),
            'unread_notifications' => model('NotificationModel')->getUnreadCount('coordinator',currentUser()['id']),
        ];
    }

    public function index() {
        $scope  = $this->getScope();
        $deptId = $scope['department_id'];

        $filters = [
            'session_id'    => $this->request->getGet('session_id'),
            'level_id'      => $scope['level_id']      ?: $this->request->getGet('level_id'),
            'programme_id'  => $this->request->getGet('programme_id'),
            'study_mode_id' => $scope['study_mode_id'] ?: null,
            'status'        => $this->request->getGet('status'),
        ];

        $model      = new ActivityModel();
        $activities = $model->getDepartmentActivities($deptId, $filters);

        // Students without activities — scoped
        $studentQuery = model('StudentModel')->where('department_id',$deptId)->where('status',1);
        if ($scope['level_id'])      $studentQuery->where('level_id',      $scope['level_id']);
        if ($scope['study_mode_id']) $studentQuery->where('study_mode_id', $scope['study_mode_id']);
        $allStudents = $studentQuery->findAll();
        $allIds      = array_column($allStudents, 'id');

        $submittedIds = array_column(
            $model->whereIn('student_id', $allIds ?: [0])->whereIn('status',['Submitted','Reviewed'])->findAll(),
            'student_id'
        );
        $noActivity = array_filter($allStudents, fn($s) => !in_array($s['id'], $submittedIds));

        $exercise   = model('SiwesExerciseModel')->getActive();

        return view('coordinator/activities/index', array_merge($this->notif(), [
            'title'       => 'Activity Monitoring',
            'activities'  => $activities,
            'no_activity' => array_values($noActivity),
            'filters'     => $filters,
            'scope'       => $scope,
            'total'       => count($activities),
            'submitted'   => count(array_filter($activities, fn($a) => $a['status'] !== 'Draft')),
            'reviewed'    => count(array_filter($activities, fn($a) => $a['status'] === 'Reviewed')),
            'sessions'    => model('AcademicSessionModel')->where('status',1)->findAll(),
            'levels'      => model('LevelModel')->where('status',1)->orderBy('level_order')->findAll(),
            'programmes'  => model('ProgrammeModel')->where('department_id',$deptId)->findAll(),
        ]));
    }
}