<?php namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Services\AttendanceService;
use App\Models\AttendanceModel;
use App\Models\ActivityModel;
use App\Models\FeedbackModel;
use App\Models\EvaluationModel;
use App\Models\PlacementModel;
use App\Models\SiwesExerciseModel;

class PerformanceController extends BaseController
{
    public function __construct() { helper('siwes'); }
    private function sid(): int { return currentUser()['reference_id']; }
    private function notif(): array {
        return ['notifications'=>model('NotificationModel')->getUserNotifications('student',currentUser()['id']),'unread_notifications'=>model('NotificationModel')->getUnreadCount('student',currentUser()['id'])];
    }

    public function index()
    {
        $sid       = $this->sid();
        $placement = (new PlacementModel())->getStudentApprovedPlacement($sid);
        $exercise  = $placement ? (new SiwesExerciseModel())->find($placement['siwes_exercise_id']) : null;
        $analytics = $exercise ? (new AttendanceService())->getStudentAnalytics($sid, $exercise) : null;
        $actStats  = (new ActivityModel())->countByStatus($sid);
        $feedback  = (new FeedbackModel())->getByStudent($sid);
        $evaluation= (new EvaluationModel())->getForStudent($sid);
        $student   = model('StudentModel')->getFullProfile($sid);

        return view('student/performance', array_merge($this->notif(), [
            'title'      => 'My Performance',
            'student'    => $student,
            'placement'  => $placement,
            'exercise'   => $exercise,
            'analytics'  => $analytics,
            'act_stats'  => $actStats,
            'feedback'   => $feedback,
            'evaluation' => $evaluation,
        ]));
    }
}
