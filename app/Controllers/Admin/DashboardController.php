<?php namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class DashboardController extends BaseController {
    public function __construct() { helper('siwes'); }

    public function index() {
        $data = [
            'title'              => 'Admin Dashboard',
            'total_students'     => model('StudentModel')->countAllResults(),
            'total_coordinators' => model('CoordinatorModel')->where('status',1)->countAllResults(),
            'total_supervisors'  => model('SupervisorModel')->where('status',1)->countAllResults(),
            'total_organizations'=> model('OrganizationModel')->where('status',1)->countAllResults(),
            'active_placements'  => model('PlacementModel')->where('status','Approved')->countAllResults(),
            'current_session'    => model('AcademicSessionModel')->getCurrent(),
            'current_exercise'   => model('SiwesExerciseModel')->getActive(),
            'recent_placements'  => model('PlacementModel')
                ->select('placements.*, students.surname, students.first_name, organizations.organization_name')
                ->join('students','students.id=placements.student_id','left')
                ->join('organizations','organizations.id=placements.organization_id','left')
                ->orderBy('placements.created_at','DESC')->limit(5)->findAll(),
            'notifications'        => model('NotificationModel')->getUserNotifications('admin', currentUser()['reference_id']),
            'unread_notifications' => model('NotificationModel')->getUnreadCount('admin', currentUser()['reference_id']),
        ];

        $data['completion_rate']     = (new \App\Services\ComplianceService())->getInstitutionCompliance()['completion_rate'];
        $data['pending_evaluations'] = model('EvaluationModel')->where('status','Submitted')->countAllResults();
        $data['total_activities']    = \Config\Database::connect()->table('activities')->whereIn('status',['Submitted','Reviewed'])->countAllResults();

        return view('admin/dashboard', $data);
    }
}