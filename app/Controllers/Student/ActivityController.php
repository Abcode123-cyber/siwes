<?php namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Services\ActivityService;
use App\Models\ActivityModel;
use App\Models\ActivityFileModel;
use App\Models\FeedbackModel;
use App\Models\WorkCategoryModel;
use App\Models\PlacementModel;
use App\Models\SiwesExerciseModel;

class ActivityController extends BaseController
{
    public function __construct() { helper('siwes'); }

    private function sid(): int { return currentUser()['reference_id']; }
    private function notif(): array {
        return [
            'notifications'        => model('NotificationModel')->getUserNotifications('student', currentUser()['id']),
            'unread_notifications' => model('NotificationModel')->getUnreadCount('student', currentUser()['id']),
        ];
    }

    /** Activity list + submission form */
    public function index()
    {
        $sid      = $this->sid();
        $svc      = new ActivityService();
        $filters  = [
            'month'       => $this->request->getGet('month'),
            'year'        => $this->request->getGet('year')  ?? date('Y'),
            'status'      => $this->request->getGet('status'),
            'category_id' => $this->request->getGet('category_id'),
        ];
        $eligible   = $svc->checkEligibility($sid);
        $activities = (new ActivityModel())->getStudentActivities($sid, $filters);
        $stats      = (new ActivityModel())->countByStatus($sid);
        $placement  = (new PlacementModel())->getStudentApprovedPlacement($sid);
        $exercise   = $placement ? (new SiwesExerciseModel())->find($placement['siwes_exercise_id']) : null;

        return view('student/activities', array_merge($this->notif(), [
            'title'      => 'My Activities',
            'activities' => $activities,
            'stats'      => $stats,
            'eligible'   => $eligible,
            'placement'  => $placement,
            'exercise'   => $exercise,
            'filters'    => $filters,
            'categories' => (new WorkCategoryModel())->getActive(),
        ]));
    }

    /** View single activity + evidence + feedback */
    public function view(int $id)
    {
        $sid      = $this->sid();
        $activity = (new ActivityModel())->getWithDetails($id);
        if (!$activity || $activity['student_id'] != $sid)
            return redirect()->to('/student/activities')->with('error','Activity not found.');

        return view('student/activity_view', array_merge($this->notif(), [
            'title'    => 'Activity Details',
            'activity' => $activity,
            'files'    => (new ActivityFileModel())->getByActivity($id),
            'feedback' => (new FeedbackModel())->getByActivity($id),
        ]));
    }

    /** AJAX — save (draft or submit) */
    public function save()
    {
        $sid    = $this->sid();
        $id     = $this->request->getPost('id') ?: null;
        $action = $this->request->getPost('action') === 'submit' ? 'submit' : 'draft';
        $result = (new ActivityService())->save($sid, $this->request->getPost(), $action, $id ? (int)$id : null);
        return $this->response->setJSON($result);
    }

    /** AJAX — submit existing draft */
    public function submitDraft(int $id)
    {
        return $this->response->setJSON((new ActivityService())->submitDraft($this->sid(), $id));
    }

    /** AJAX — upload evidence files */
    public function uploadFiles(int $id)
    {
        $files = $this->request->getFiles('evidence_files') ?? [];
        if (empty($files)) return $this->response->setJSON(responseError('No files received.'));
        // Flatten if needed (multi-file input returns array)
        $flat = [];
        foreach ($files as $f) { is_array($f) ? array_push($flat,...$f) : $flat[] = $f; }
        return $this->response->setJSON((new ActivityService())->uploadFiles($id, $this->sid(), $flat));
    }

    /** Serve evidence file (only for owner) */
    public function file(string $filename)
    {
        $record = (new ActivityFileModel())->where('file_path', basename($filename))->first();
        if (!$record) return $this->response->setStatusCode(404);
        $activity = (new ActivityModel())->find($record['activity_id']);
        if (!$activity || $activity['student_id'] != $this->sid()) return $this->response->setStatusCode(403);
        $path = WRITEPATH . 'uploads/activity_files/' . basename($filename);
        if (!file_exists($path)) return $this->response->setStatusCode(404);
        return $this->response->setHeader('Content-Type', $record['mime_type'])->setBody(file_get_contents($path));
    }

    /** My feedback from supervisors */
    public function feedback()
    {
        return view('student/feedback', array_merge($this->notif(), [
            'title'    => 'Supervisor Feedback',
            'feedback' => (new FeedbackModel())->getByStudent($this->sid()),
        ]));
    }
}
