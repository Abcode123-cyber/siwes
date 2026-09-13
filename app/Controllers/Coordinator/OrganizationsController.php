<?php namespace App\Controllers\Coordinator;
use App\Controllers\BaseController;
use App\Services\OrganizationService;

class OrganizationsController extends BaseController {
    public function __construct() { helper('siwes'); }

    private function getDeptId(): int {
        return model('CoordinatorModel')->find(currentUser()['reference_id'])['department_id'];
    }

    private function notif(): array {
        return [
            'notifications'        => model('NotificationModel')->getUserNotifications('coordinator', currentUser()['id']),
            'unread_notifications' => model('NotificationModel')->getUnreadCount('coordinator', currentUser()['id']),
        ];
    }

    public function index() {
        $d = $this->getDeptId();
        return view('coordinator/organizations/index', array_merge($this->notif(), [
            'title'         => 'Organizations',
            'organizations' => model('OrganizationModel')->where('department_id', $d)->findAll(),
            'department'    => model('DepartmentModel')->find($d),
        ]));
    }

    public function saveOrganization() {
        $id   = $this->request->getPost('id') ?: null;
        $data = $this->request->getPost();
        $data['department_id'] = $this->getDeptId();
        return $this->response->setJSON(
            (new OrganizationService())->save($data, $id ? (int)$id : null, currentUser()['reference_id'])
        );
    }

    public function requests() {
        $d = $this->getDeptId();
        $requests = model('OrganizationRequestModel')
            ->select('organization_requests.*, students.surname, students.first_name, students.matric_no')
            ->join('students', 'students.id = organization_requests.student_id', 'left')
            ->where('students.department_id', $d)
            ->orderBy('organization_requests.created_at', 'DESC')
            ->findAll();

        return view('coordinator/organizations/requests', array_merge($this->notif(), [
            'title'    => 'Organization Requests',
            'requests' => $requests,
        ]));
    }

    public function getRequest(int $id) {
        $request = model('OrganizationRequestModel')
            ->select('organization_requests.*, students.surname, students.first_name, students.matric_no, students.email as student_email, departments.name as department_name, levels.name as level_name')
            ->join('students',    'students.id = organization_requests.student_id',       'left')
            ->join('departments', 'departments.id = students.department_id',              'left')
            ->join('levels',      'levels.id = students.level_id',                       'left')
            ->where('organization_requests.id', $id)
            ->first();

        if (!$request) return $this->response->setJSON(responseError('Request not found.'));

        // Verify it belongs to coordinator's department
        $deptId = $this->getDeptId();
        if ($request['department_name'] !== model('DepartmentModel')->find($deptId)['name'])
            return $this->response->setJSON(responseError('Access denied.'));

        return $this->response->setJSON(responseSuccess('OK', $request));
    }

    public function approveRequest(int $id) {
        return $this->response->setJSON((new OrganizationService())->approveRequest($id, currentUser()['reference_id']));
    }

    public function rejectRequest(int $id) {
        return $this->response->setJSON((new OrganizationService())->rejectRequest($id, currentUser()['reference_id'], $this->request->getPost('remarks') ?? 'Rejected'));
    }
}