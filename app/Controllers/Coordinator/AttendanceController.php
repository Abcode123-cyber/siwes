<?php namespace App\Controllers\Coordinator;

use App\Controllers\BaseController;
use App\Models\AttendanceModel;

class AttendanceController extends BaseController {
    public function __construct() { helper('siwes'); }

    private function getScope(): array {
        return model('CoordinatorModel')->getScope(currentUser()['reference_id']);
    }

    public function index() {
        $scope   = $this->getScope();
        $deptId  = $scope['department_id'];
        $request = $this->request;

        // Filters from URL — scope overrides level/mode if set
        $filters = [
            'session_id'      => $request->getGet('session_id'),
            'level_id'        => $scope['level_id']      ?: $request->getGet('level_id'),
            'programme_id'    => $request->getGet('programme_id'),
            'organization_id' => $request->getGet('organization_id'),
            'study_mode_id'   => $scope['study_mode_id'] ?: null,
        ];

        $model   = new AttendanceModel();
        $records = $model->getDepartmentAttendance($deptId, $filters);

        // Count only scoped students for compliance
        $studentQuery = model('StudentModel')->where('department_id', $deptId);
        if ($scope['level_id'])      $studentQuery->where('level_id',      $scope['level_id']);
        if ($scope['study_mode_id']) $studentQuery->where('study_mode_id', $scope['study_mode_id']);
        $allStudents   = $studentQuery->findAll();
        $totalStudents = count($allStudents);
        $studentIds    = array_column($allStudents, 'id');

        $today        = date('Y-m-d');
        $presentToday = $studentIds
            ? $model->select('attendance.student_id')->whereIn('attendance.student_id',$studentIds)->where('attendance_date',$today)->where('status','Present')->countAllResults()
            : 0;
        $missingToday = max(0, $totalStudents - $presentToday);

        return view('coordinator/attendance/index', [
            'title'          => 'Attendance Monitoring',
            'records'        => $records,
            'filters'        => $filters,
            'scope'          => $scope,
            'total_students' => $totalStudents,
            'present_today'  => $presentToday,
            'missing_today'  => $missingToday,
            'sessions'       => model('AcademicSessionModel')->where('status',1)->findAll(),
            'levels'         => model('LevelModel')->where('status',1)->orderBy('level_order')->findAll(),
            'programmes'     => model('ProgrammeModel')->where('department_id',$deptId)->findAll(),
            'organizations'  => model('OrganizationModel')->where('department_id',$deptId)->findAll(),
            'notifications'        => model('NotificationModel')->getUserNotifications('coordinator',currentUser()['id']),
            'unread_notifications' => model('NotificationModel')->getUnreadCount('coordinator',currentUser()['id']),
        ]);
    }
}