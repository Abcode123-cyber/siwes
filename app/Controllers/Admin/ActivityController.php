<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityModel;
use App\Models\WorkCategoryModel;

class ActivityController extends BaseController
{
    public function __construct() { helper('siwes'); }
    private function notif(): array {
        return [
            'notifications'        => model('NotificationModel')->getUserNotifications('admin', currentUser()['reference_id']),
            'unread_notifications' => model('NotificationModel')->getUnreadCount('admin', currentUser()['reference_id']),
        ];
    }

    public function index()
    {
        $filters = [
            'faculty_id'    => $this->request->getGet('faculty_id'),
            'department_id' => $this->request->getGet('department_id'),
            'status'        => $this->request->getGet('status'),
        ];
        $model      = new ActivityModel();
        $activities = $model->getInstitutionActivities($filters);
        $total      = count($activities);
        $submitted  = count(array_filter($activities,fn($a)=>$a['status']!=='Draft'));
        $reviewed   = count(array_filter($activities,fn($a)=>$a['status']==='Reviewed'));
        $pending    = count(array_filter($activities,fn($a)=>$a['status']==='Submitted'));

        return view('admin/activities/index', array_merge($this->notif(), [
            'title'       => 'Institution Activities',
            'activities'  => $activities,
            'filters'     => $filters,
            'total'       => $total,
            'submitted'   => $submitted,
            'reviewed'    => $reviewed,
            'pending'     => $pending,
            'faculties'   => model('FacultyModel')->where('status',1)->findAll(),
            'departments' => model('DepartmentModel')->where('status',1)->findAll(),
        ]));
    }

    // Work category management
    public function categories()
    {
        return view('admin/activities/categories', array_merge($this->notif(), [
            'title'      => 'Work Categories',
            'categories' => (new WorkCategoryModel())->orderBy('name')->findAll(),
        ]));
    }

    public function saveCategory()
    {
        $id   = $this->request->getPost('id');
        $data = ['name' => $this->request->getPost('name'), 'status' => 1];
        $id ? model('WorkCategoryModel')->update($id,$data)
            : model('WorkCategoryModel')->insert(array_merge($data,['created_at'=>date('Y-m-d H:i:s')]));
        return $this->response->setJSON(responseSuccess($id ? 'Category updated.' : 'Category created.'));
    }

    public function toggleCategory(int $id)
    {
        $m = model('WorkCategoryModel'); $r = $m->find($id);
        $m->update($id,['status'=>$r['status']?0:1]);
        return $this->response->setJSON(responseSuccess('Status updated.'));
    }
}
