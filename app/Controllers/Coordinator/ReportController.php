<?php namespace App\Controllers\Coordinator;

use App\Controllers\BaseController;
use App\Models\AttendanceModel;
use App\Models\ActivityModel;
use App\Models\EvaluationModel;

class ReportController extends BaseController {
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

        // Scoped students
        $studentQuery = model('StudentModel')->where('department_id',$deptId)->where('status',1);
        if ($scope['level_id'])      $studentQuery->where('level_id',      $scope['level_id']);
        if ($scope['study_mode_id']) $studentQuery->where('study_mode_id', $scope['study_mode_id']);
        $students = $studentQuery->findAll();
        $studentIds = array_column($students, 'id');

        $exercise   = model('SiwesExerciseModel')->getActive();
        $attModel   = new AttendanceModel();
        $actModel   = new ActivityModel();
        $evalModel  = new EvaluationModel();

        // Compliance — scoped
        $noAttendance = $noActivities = $noEvaluation = $poorCompliance = [];
        $weeksSince   = $exercise ? max(0,(int)floor((time()-strtotime($exercise['start_date']))/604800)) : 0;

        foreach ($students as $s) {
            $sid      = $s['id'];
            $placement= model('PlacementModel')->getStudentApprovedPlacement($sid);
            if (!$placement) continue;
            $attCnt   = $attModel->where('student_id',$sid)->where('status','Present')->countAllResults();
            $actCnt   = $actModel->where('student_id',$sid)->whereIn('status',['Submitted','Reviewed'])->countAllResults();
            $eval     = $evalModel->where('student_id',$sid)->first();
            if ($attCnt === 0) $noAttendance[] = $s;
            if ($actCnt === 0) $noActivities[]  = $s;
            if (!$eval)        $noEvaluation[]  = $s;
            $expected = max(1, $weeksSince * 5);
            if ($actCnt / $expected < 0.5 && $weeksSince >= 2) $poorCompliance[] = $s;
        }

        $compliance = [
            'no_attendance'  => $noAttendance,
            'no_activities'  => $noActivities,
            'no_evaluation'  => $noEvaluation,
            'poor_compliance'=> $poorCompliance,
            'total_students' => count($students),
        ];

        // Evaluations — scoped
        $evaluations = $studentIds
            ? $evalModel->select('evaluations.*, students.surname, students.first_name, students.matric_no, supervisors.full_name as supervisor_name, organizations.organization_name')
                ->join('students','students.id=evaluations.student_id','left')
                ->join('supervisors','supervisors.id=evaluations.supervisor_id','left')
                ->join('placements','placements.id=evaluations.placement_id','left')
                ->join('organizations','organizations.id=placements.organization_id','left')
                ->whereIn('evaluations.student_id',$studentIds)
                ->orderBy('evaluations.created_at','DESC')->findAll()
            : [];

        // Per-student stats
        $studentStats = [];
        foreach ($students as $s) {
            $sid      = $s['id'];
            $placement= model('PlacementModel')->getStudentApprovedPlacement($sid);
            $attCnt   = $attModel->where('student_id',$sid)->where('status','Present')->countAllResults();
            $actCnt   = $actModel->where('student_id',$sid)->whereIn('status',['Submitted','Reviewed'])->countAllResults();
            $eval     = $evalModel->where('student_id',$sid)->first();
            $expected = max(1, $weeksSince * 5);
            $attPct   = $weeksSince > 0 ? min(100, round($attCnt / $expected * 100)) : 0;
            $studentStats[] = [
                'student'   => $s,
                'placement' => $placement,
                'att_count' => $attCnt,
                'act_count' => $actCnt,
                'att_pct'   => $attPct,
                'eval'      => $eval,
            ];
        }

        return view('coordinator/reports/index', array_merge($this->notif(), [
            'title'         => 'Department Reports',
            'compliance'    => $compliance,
            'evaluations'   => $evaluations,
            'student_stats' => $studentStats,
            'exercise'      => $exercise,
            'department'    => model('DepartmentModel')->find($deptId),
            'scope'         => $scope,
            'scope_level'   => $scope['level_id']      ? model('LevelModel')->find($scope['level_id'])          : null,
            'scope_mode'    => $scope['study_mode_id'] ? model('StudyModeModel')->find($scope['study_mode_id']) : null,
        ]));
    }
}