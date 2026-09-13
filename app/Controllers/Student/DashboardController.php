<?php namespace App\Controllers\Student;
use App\Controllers\BaseController;

class DashboardController extends BaseController {
    public function __construct() { helper('siwes'); }

    private function sid(): int { return currentUser()['reference_id']; }

    private function notif(): array {
        return [
            'notifications'        => model('NotificationModel')->getUserNotifications('student', currentUser()['id']),
            'unread_notifications' => model('NotificationModel')->getUnreadCount('student', currentUser()['id']),
        ];
    }

    public function index() {
        $studentId  = $this->sid();
        $student    = model('StudentModel')->getFullProfile($studentId);
        $siwesStatus= getSiwesStatus($studentId, $student['level_id']);
        $placement  = null; $countdown = null;

        if (isset($siwesStatus['placement'])) {
            $placement = model('PlacementModel')->getStudentApprovedPlacement($studentId);
            if ($siwesStatus['status'] === 'starts_soon' && isset($siwesStatus['exercise'])) {
                $startTs = strtotime($siwesStatus['exercise']['start_date']);
                $now     = time();
                if ($startTs > $now) {
                    $diff = $startTs - $now;
                    $countdown = ['days'=>floor($diff/86400),'hours'=>floor(($diff%86400)/3600),'minutes'=>floor(($diff%3600)/60)];
                }
            }
        }

        // Supervisor from allocation
        $allocation = model('SupervisorAllocationModel')->getByStudent($studentId);

        return view('student/dashboard', array_merge($this->notif(), [
            'title'        => 'My Dashboard',
            'student'      => $student,
            'siwes_status' => $siwesStatus,
            'placement'    => $placement,
            'allocation'   => $allocation,
            'countdown'    => $countdown,
        ]));
    }

    public function orgRequests() {
        $sid      = $this->sid();
        $student  = model('StudentModel')->getFullProfile($sid);
        $deptId   = $student['department_id'] ?? null;

        // All approved organizations in student's department
        $organizations = $deptId
            ? model('OrganizationModel')->where('department_id', $deptId)->where('status', 1)->orderBy('organization_name')->findAll()
            : [];

        // Student's own requests
        $requests = model('OrganizationRequestModel')->where('student_id', $sid)->orderBy('created_at', 'DESC')->findAll();

        return view('student/org_requests', array_merge($this->notif(), [
            'title'         => 'Organization Request',
            'requests'      => $requests,
            'organizations' => $organizations,
            'has_pending'   => (bool)model('OrganizationRequestModel')->where('student_id', $sid)->where('status', 'Pending')->first(),
            'student'       => $student,
        ]));
    }

    public function submitOrgRequest() {
        $sid = $this->sid();
        if (model('OrganizationRequestModel')->where('student_id', $sid)->where('status', 'Pending')->first())
            return $this->response->setJSON(responseError('You already have a pending organization request.'));

        // If picking existing org
        $existingOrgId = $this->request->getPost('existing_org_id');
        if ($existingOrgId) {
            $org = model('OrganizationModel')->find((int)$existingOrgId);
            if (!$org) return $this->response->setJSON(responseError('Selected organization not found.'));
            model('OrganizationRequestModel')->insert([
                'student_id'       => $sid,
                'organization_name'=> $org['organization_name'],
                'contact_person'   => $org['contact_person'] ?? '',
                'phone'            => $org['phone']          ?? '',
                'email'            => $org['email']          ?? '',
                'address'          => $org['address']        ?? '',
                'latitude'         => $org['latitude']       ?? null,
                'longitude'        => $org['longitude']      ?? null,
                'status'           => 'Pending',
                'created_at'       => date('Y-m-d H:i:s'),
            ]);
        } else {
            // Manual new org entry
            $orgName = trim($this->request->getPost('organization_name') ?? '');
            if (!$orgName) return $this->response->setJSON(responseError('Organization name is required.'));
            model('OrganizationRequestModel')->insert([
                'student_id'       => $sid,
                'organization_name'=> $orgName,
                'contact_person'   => $this->request->getPost('contact_person') ?? '',
                'phone'            => $this->request->getPost('phone')           ?? '',
                'email'            => $this->request->getPost('email')           ?? '',
                'address'          => $this->request->getPost('address')         ?? '',
                'latitude'         => $this->request->getPost('latitude')        ?: null,
                'longitude'        => $this->request->getPost('longitude')       ?: null,
                'status'           => 'Pending',
                'created_at'       => date('Y-m-d H:i:s'),
            ]);
        }

        logAudit('ORG_REQUEST_SUBMITTED', 'Student submitted organization request');
        return $this->response->setJSON(responseSuccess('Organization request submitted successfully. Your coordinator will review it.'));
    }

    public function placementInfo() {
        $sid = $this->sid();
        return view('student/placement', array_merge($this->notif(), [
            'title'      => 'My Placement',
            'placement'  => model('PlacementModel')->getStudentApprovedPlacement($sid),
            'allocation' => model('SupervisorAllocationModel')->getByStudent($sid),
            'student'    => model('StudentModel')->find($sid),
        ]));
    }

    public function profile() {
        return view('student/profile', array_merge($this->notif(), [
            'title'   => 'My Profile',
            'student' => model('StudentModel')->getFullProfile($this->sid()),
        ]));
    }

    public function markRead(int $id) {
        model('NotificationModel')->update($id, ['is_read' => 1]);
        return $this->response->setJSON(responseSuccess('Marked read.'));
    }
}