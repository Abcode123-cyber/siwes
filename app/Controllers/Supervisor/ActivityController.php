<?php namespace App\Controllers\Supervisor;

use App\Controllers\BaseController;
use App\Services\ActivityService;
use App\Models\ActivityModel;
use App\Models\ActivityFileModel;
use App\Models\FeedbackModel;
use App\Models\PlacementModel;

class ActivityController extends BaseController
{
    public function __construct() { helper('siwes'); }
    private function sid(): int { return currentUser()['reference_id']; }
    private function notif(): array {
        return [
            'notifications'        => model('NotificationModel')->getUserNotifications('supervisor', currentUser()['id']),
            'unread_notifications' => model('NotificationModel')->getUnreadCount('supervisor', currentUser()['id']),
        ];
    }

    /** Activity list for assigned students */
    public function index()
    {
        $supId    = $this->sid();
        $filters  = [
            'student_id' => $this->request->getGet('student_id'),
            'status'     => $this->request->getGet('status'),
            'date_from'  => $this->request->getGet('date_from'),
            'date_to'    => $this->request->getGet('date_to'),
        ];
        $activities = (new ActivityModel())->getSupervisorActivities($supId, $filters);
        $students   = (new PlacementModel())
            ->select('placements.student_id, students.surname, students.first_name, students.matric_no')
            ->join('students','students.id = placements.student_id','left')
            ->where('placements.supervisor_id',$supId)->findAll();

        // Stats per student for compliance
        $svc = new ActivityService();
        $complianceMap = [];
        $exercise = model('SiwesExerciseModel')->getActive();
        if ($exercise) {
            $weeksSince = max(0, (int)floor((time() - strtotime($exercise['start_date'])) / 604800));
            foreach ($students as $s) {
                $cnt = (new ActivityModel())->where('student_id',$s['student_id'])->where('status !=','Draft')->countAllResults();
                $complianceMap[$s['student_id']] = $svc->getComplianceLevel($cnt, $weeksSince);
            }
        }

        return view('supervisor/activities/index', array_merge($this->notif(), [
            'title'         => 'Student Activities',
            'activities'    => $activities,
            'students'      => $students,
            'filters'       => $filters,
            'compliance'    => $complianceMap,
            'pending_count' => (new ActivityModel())->getSupervisorActivities($supId,['status'=>'Submitted']),
        ]));
    }

    /** View + review single activity */
    public function view(int $id)
    {
        $activity = (new ActivityModel())->getWithDetails($id);
        if (!$activity) return redirect()->to('/supervisor/activities')->with('error','Not found.');

        return view('supervisor/activities/view', array_merge($this->notif(), [
            'title'    => 'Review Activity',
            'activity' => $activity,
            'files'    => (new ActivityFileModel())->getByActivity($id),
            'feedback' => (new FeedbackModel())->getByActivity($id),
        ]));
    }

    /** AJAX — mark as Reviewed or Requires Attention */
    public function review(int $id)
    {
        $status = $this->request->getPost('status');
        return $this->response->setJSON((new ActivityService())->review($id, $this->sid(), $status));
    }

    /** AJAX — submit feedback */
    public function feedback(int $id)
    {
        return $this->response->setJSON((new ActivityService())->addFeedback(
            $id,
            $this->sid(),
            $this->request->getPost('feedback_type') ?? 'Comment',
            $this->request->getPost('feedback_text') ?? ''
        ));
    }

    /** Serve evidence file for supervisor */
    public function file(string $filename)
    {
        $path = WRITEPATH . 'uploads/activity_files/' . basename($filename);
        if (!file_exists($path)) return $this->response->setStatusCode(404);
        $record = (new ActivityFileModel())->where('file_path', basename($filename))->first();
        $mime   = $record['mime_type'] ?? 'application/octet-stream';
        return $this->response->setHeader('Content-Type',$mime)->setBody(file_get_contents($path));
    }
}
