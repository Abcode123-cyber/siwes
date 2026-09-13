<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AttendanceModel;
use App\Models\ActivityModel;
use App\Models\EvaluationModel;
use App\Services\ComplianceService;

class ReportController extends BaseController
{
    public function __construct() { helper('siwes'); }
    private function notif(): array {
        return ['notifications'=>model('NotificationModel')->getUserNotifications('admin',currentUser()['reference_id']),'unread_notifications'=>model('NotificationModel')->getUnreadCount('admin',currentUser()['reference_id'])];
    }

    public function attendance()
    {
        $f = ['faculty_id'=>$this->request->getGet('faculty_id'),'department_id'=>$this->request->getGet('department_id'),'session_id'=>$this->request->getGet('session_id'),'organization_id'=>$this->request->getGet('organization_id'),'date_from'=>$this->request->getGet('date_from')??date('Y-m-01'),'date_to'=>$this->request->getGet('date_to')??date('Y-m-d')];
        $records = (new AttendanceModel())->getInstitutionAttendance($f);
        // Aggregate per student
        $perStudent = [];
        foreach ($records as $r) {
            $sid = $r['student_id'];
            if (!isset($perStudent[$sid])) $perStudent[$sid] = ['surname'=>$r['surname'],'first_name'=>$r['first_name'],'matric_no'=>$r['matric_no'],'department_name'=>$r['department_name'],'faculty_name'=>$r['faculty_name'],'present'=>0,'rejected'=>0];
            if ($r['status']==='Present') $perStudent[$sid]['present']++;
            else                          $perStudent[$sid]['rejected']++;
        }
        return view('admin/reports/attendance', array_merge($this->notif(), ['title'=>'Attendance Report','records'=>$perStudent,'filters'=>$f,'faculties'=>model('FacultyModel')->where('status',1)->findAll(),'departments'=>model('DepartmentModel')->where('status',1)->findAll(),'sessions'=>model('AcademicSessionModel')->where('status',1)->findAll(),'organizations'=>model('OrganizationModel')->where('status',1)->findAll()]));
    }

    public function activities()
    {
        $f = ['faculty_id'=>$this->request->getGet('faculty_id'),'department_id'=>$this->request->getGet('department_id'),'status'=>$this->request->getGet('status')];
        $activities = (new ActivityModel())->getInstitutionActivities($f);
        $perStudent = [];
        foreach ($activities as $a) {
            $sid = $a['student_id'];
            if (!isset($perStudent[$sid])) $perStudent[$sid] = ['surname'=>$a['surname'],'first_name'=>$a['first_name'],'matric_no'=>$a['matric_no'],'department_name'=>$a['department_name'],'faculty_name'=>$a['faculty_name'],'total'=>0,'submitted'=>0,'reviewed'=>0,'draft'=>0];
            $perStudent[$sid]['total']++;
            $st = $a['status'];
            if ($st==='Draft') $perStudent[$sid]['draft']++;
            elseif ($st==='Submitted') $perStudent[$sid]['submitted']++;
            elseif ($st==='Reviewed') { $perStudent[$sid]['reviewed']++; $perStudent[$sid]['submitted']++; }
        }
        return view('admin/reports/activities', array_merge($this->notif(), ['title'=>'Activity Report','records'=>$perStudent,'filters'=>$f,'faculties'=>model('FacultyModel')->where('status',1)->findAll(),'departments'=>model('DepartmentModel')->where('status',1)->findAll()]));
    }

    public function completion()
    {
        $compliance = (new ComplianceService())->getInstitutionCompliance();
        // Per department breakdown
        $depts = model('DepartmentModel')->select('departments.*, faculties.name as faculty_name')->join('faculties','faculties.id=departments.faculty_id','left')->where('departments.status',1)->findAll();
        $deptStats = [];
        $db = \Config\Database::connect();
        foreach ($depts as $d) {
            $did   = $d['id'];
            $total = model('StudentModel')->where('department_id',$did)->countAllResults();
            $placed = model('PlacementModel')->select('placements.id')->join('students','students.id=placements.student_id')->where('students.department_id',$did)->whereIn('placements.status',['Approved','Completed'])->countAllResults();
            $comp  = model('PlacementModel')->select('placements.id')->join('students','students.id=placements.student_id')->where('students.department_id',$did)->where('placements.status','Completed')->countAllResults();
            $deptStats[] = array_merge($d, ['total'=>$total,'placed'=>$placed,'completed'=>$comp,'rate'=>$placed>0?round($comp/$placed*100,1):0]);
        }
        return view('admin/reports/completion', array_merge($this->notif(), ['title'=>'Completion Report','compliance'=>$compliance,'dept_stats'=>$deptStats]));
    }

    public function analytics()
    {
        $db = \Config\Database::connect();
        // Monthly attendance trend (last 6 months)
        $monthlyAtt = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = date('Y-m', strtotime("-{$i} months"));
            $cnt = $db->table('attendance')->where("DATE_FORMAT(attendance_date,'%Y-%m')",$m)->where('status','Present')->countAllResults();
            $monthlyAtt[] = ['month'=>date('M Y',strtotime($m.'-01')),'count'=>$cnt];
        }
        // Monthly activity trend
        $monthlyAct = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = date('Y-m', strtotime("-{$i} months"));
            $cnt = $db->table('activities')->where("DATE_FORMAT(activity_date,'%Y-%m')",$m)->whereIn('status',['Submitted','Reviewed'])->countAllResults();
            $monthlyAct[] = ['month'=>date('M Y',strtotime($m.'-01')),'count'=>$cnt];
        }
        $recDist = (new EvaluationModel())->getRecommendationDistribution();
        $compliance = (new ComplianceService())->getInstitutionCompliance();

        return view('admin/analytics/index', array_merge($this->notif(), [
            'title'        => 'Analytics Dashboard',
            'monthly_att'  => $monthlyAtt,
            'monthly_act'  => $monthlyAct,
            'rec_dist'     => $recDist,
            'compliance'   => $compliance,
            'total_students'=> model('StudentModel')->where('status',1)->countAllResults(),
            'active_placements' => model('PlacementModel')->where('status','Approved')->countAllResults(),
            'completed_placements' => model('PlacementModel')->where('status','Completed')->countAllResults(),
            'pending_evaluations'  => model('EvaluationModel')->where('status','Submitted')->countAllResults(),
        ]));
    }

    // Print-friendly report (no layout)
    public function print(string $type)
    {
        $f = $this->request->getGet();
        switch ($type) {
            case 'attendance': $data = (new AttendanceModel())->getInstitutionAttendance($f); break;
            case 'activities': $data = (new ActivityModel())->getInstitutionActivities($f); break;
            case 'evaluations':$data = (new EvaluationModel())->getInstitutionEvaluations($f); break;
            default: return redirect()->to('/admin/reports/attendance');
        }
        return view('reports/print', ['title'=>ucfirst($type).' Report','type'=>$type,'data'=>$data,'filters'=>$f,'institution'=>model('SettingModel')->get('institution_name')]);
    }
}
