<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AttendanceModel;

class AttendanceController extends BaseController
{
    public function __construct() { helper('siwes'); }

    public function index()
    {
        $request = $this->request;
        $filters = [
            'faculty_id'      => $request->getGet('faculty_id'),
            'department_id'   => $request->getGet('department_id'),
            'session_id'      => $request->getGet('session_id'),
            'organization_id' => $request->getGet('organization_id'),
            'date_from'       => $request->getGet('date_from') ?? date('Y-m-01'),
            'date_to'         => $request->getGet('date_to')   ?? date('Y-m-d'),
        ];

        $model   = new AttendanceModel();
        $records = $model->getInstitutionAttendance($filters);
        $summary = $model->getDailySummary(date('Y-m-d'));

        return view('admin/attendance/index', [
            'title'         => 'Institution Attendance',
            'records'       => $records,
            'filters'       => $filters,
            'daily_summary' => $summary,
            'faculties'     => model('FacultyModel')->where('status', 1)->findAll(),
            'departments'   => model('DepartmentModel')->where('status', 1)->findAll(),
            'sessions'      => model('AcademicSessionModel')->where('status', 1)->findAll(),
            'organizations' => model('OrganizationModel')->where('status', 1)->findAll(),
            'notifications'        => model('NotificationModel')->getUserNotifications('admin', currentUser()['reference_id']),
            'unread_notifications' => model('NotificationModel')->getUnreadCount('admin', currentUser()['reference_id']),
        ]);
    }
}
