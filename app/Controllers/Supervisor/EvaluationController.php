<?php namespace App\Controllers\Supervisor;

use App\Controllers\BaseController;
use App\Services\EvaluationService;
use App\Models\EvaluationModel;
use App\Models\PlacementModel;
use App\Models\AttendanceModel;
use App\Models\ActivityModel;

class EvaluationController extends BaseController
{
    public function __construct() { helper('siwes'); }
    private function sid(): int { return currentUser()['reference_id']; }
    private function notif(): array {
        return ['notifications'=>model('NotificationModel')->getUserNotifications('supervisor',currentUser()['id']),'unread_notifications'=>model('NotificationModel')->getUnreadCount('supervisor',currentUser()['id'])];
    }

    public function index()
    {
        $supId       = $this->sid();
        $evaluations = (new EvaluationModel())->getSupervisorEvaluations($supId);
        // Students assigned to this supervisor (for new evaluations)
        $students = (new PlacementModel())
            ->select('placements.student_id, placements.id as placement_id, students.surname, students.first_name, students.matric_no')
            ->join('students','students.id=placements.student_id','left')
            ->where('placements.supervisor_id',$supId)->where('placements.status','Approved')->findAll();

        return view('supervisor/evaluation/index', array_merge($this->notif(), [
            'title'       => 'Student Evaluations',
            'evaluations' => $evaluations,
            'students'    => $students,
        ]));
    }

    public function form(int $studentId)
    {
        $supId     = $this->sid();
        $placement = (new PlacementModel())->getStudentApprovedPlacement($studentId);
        $evaluation= (new EvaluationModel())->where('student_id',$studentId)->first();
        $attCount  = (new AttendanceModel())->where('student_id',$studentId)->where('status','Present')->countAllResults();
        $actCount  = (new ActivityModel())->where('student_id',$studentId)->whereIn('status',['Submitted','Reviewed'])->countAllResults();
        $student   = model('StudentModel')->getFullProfile($studentId);

        return view('supervisor/evaluation/form', array_merge($this->notif(), [
            'title'      => 'Evaluate Student',
            'student'    => $student,
            'placement'  => $placement,
            'evaluation' => $evaluation,
            'att_count'  => $attCount,
            'act_count'  => $actCount,
        ]));
    }

    public function save()
    {
        $action = $this->request->getPost('action') === 'submit' ? 'submit' : 'draft';
        return $this->response->setJSON((new EvaluationService())->save($this->sid(), $this->request->getPost(), $action));
    }
}
