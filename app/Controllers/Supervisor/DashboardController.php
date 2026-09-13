<?php namespace App\Controllers\Supervisor;
use App\Controllers\BaseController;

class DashboardController extends BaseController {
    public function __construct() { helper('siwes'); }
    public function index() {
        $supId=currentUser()['reference_id'];
        $placements=model('PlacementModel')->select('placements.*, students.surname, students.first_name, students.matric_no, organizations.organization_name')->join('students','students.id=placements.student_id','left')->join('organizations','organizations.id=placements.organization_id','left')->where('placements.supervisor_id',$supId)->findAll();
        $pendingEvals = model('EvaluationModel')->where('supervisor_id',$supId)->where('status','Draft')->countAllResults();
        $completedEvals = model('EvaluationModel')->where('supervisor_id',$supId)->where('status','Completed')->countAllResults();
        return view('supervisor/dashboard',['title'=>'Supervisor Dashboard','placements'=>$placements,'total_assigned'=>count($placements),'active_placements'=>count(array_filter($placements,fn($p)=>$p['status']==='Approved')),'notifications'=>model('NotificationModel')->getUserNotifications('supervisor',currentUser()['id']),'unread_notifications'=>model('NotificationModel')->getUnreadCount('supervisor',currentUser()['id'])]);
    }
    public function assignedStudents() {
        $supId=currentUser()['reference_id'];
        $placements=model('PlacementModel')->select('placements.*, students.surname, students.first_name, students.matric_no, students.email, students.phone, organizations.organization_name')->join('students','students.id=placements.student_id','left')->join('organizations','organizations.id=placements.organization_id','left')->where('placements.supervisor_id',$supId)->findAll();
        return view('supervisor/assigned_students',['title'=>'Assigned Students','placements'=>$placements]);
    }
}
