<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\EvaluationService;
use App\Models\EvaluationModel;

class EvaluationController extends BaseController
{
    public function __construct() { helper('siwes'); }
    private function notif(): array {
        return ['notifications'=>model('NotificationModel')->getUserNotifications('admin',currentUser()['reference_id']),'unread_notifications'=>model('NotificationModel')->getUnreadCount('admin',currentUser()['reference_id'])];
    }

    public function index()
    {
        $filters = ['faculty_id'=>$this->request->getGet('faculty_id'),'department_id'=>$this->request->getGet('department_id'),'status'=>$this->request->getGet('status')];
        $evaluations = (new EvaluationModel())->getInstitutionEvaluations($filters);
        return view('admin/reports/evaluations', array_merge($this->notif(), [
            'title'       => 'Evaluation Reports',
            'evaluations' => $evaluations,
            'filters'     => $filters,
            'dist'        => (new EvaluationModel())->getRecommendationDistribution(),
            'faculties'   => model('FacultyModel')->where('status',1)->findAll(),
            'departments' => model('DepartmentModel')->where('status',1)->findAll(),
        ]));
    }

    public function complete(int $id)
    {
        return $this->response->setJSON((new EvaluationService())->complete($id));
    }
}
