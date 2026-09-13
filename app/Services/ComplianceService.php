<?php namespace App\Services;

use App\Models\AttendanceModel;
use App\Models\ActivityModel;
use App\Models\EvaluationModel;
use App\Models\PlacementModel;
use App\Models\StudentModel;

class ComplianceService
{
    public function getDepartmentCompliance(int $deptId): array
    {
        $students   = (new StudentModel())->where('department_id',$deptId)->where('status',1)->findAll();
        $exercise   = model('SiwesExerciseModel')->getActive();
        $weeksSince = $exercise ? max(0,(int)floor((time()-strtotime($exercise['start_date']))/604800)) : 0;
        $today      = date('Y-m-d');

        $noAttendance = $noActivities = $noEvaluation = $poorCompliance = [];
        $attModel = new AttendanceModel();
        $actModel = new ActivityModel();
        $evalModel= new EvaluationModel();

        foreach ($students as $s) {
            $sid = $s['id'];
            $placement = (new PlacementModel())->getStudentApprovedPlacement($sid);
            if (!$placement) continue;

            $attCount = $attModel->where('student_id',$sid)->where('status','Present')->countAllResults();
            $actCount = $actModel->where('student_id',$sid)->whereIn('status',['Submitted','Reviewed'])->countAllResults();
            $eval     = $evalModel->where('student_id',$sid)->first();

            if ($attCount === 0) $noAttendance[] = $s;
            if ($actCount === 0) $noActivities[]  = $s;
            if (!$eval)          $noEvaluation[]  = $s;

            $expected = max(1, $weeksSince * 5);
            $ratio    = $actCount / $expected;
            if ($ratio < 0.5 && $weeksSince >= 2) $poorCompliance[] = $s;
        }

        return [
            'no_attendance' => $noAttendance,
            'no_activities' => $noActivities,
            'no_evaluation' => $noEvaluation,
            'poor_compliance'=> $poorCompliance,
            'total_students'=> count($students),
        ];
    }

    public function getInstitutionCompliance(): array
    {
        $db       = \Config\Database::connect();
        $exercise = model('SiwesExerciseModel')->getActive();

        $totalStudents     = model('StudentModel')->where('status',1)->countAllResults();
        $placedStudents    = model('PlacementModel')->whereIn('status',['Approved','Completed'])->countAllResults();
        $completedStudents = model('PlacementModel')->where('status','Completed')->countAllResults();
        $withAttendance    = $db->table('attendance')->select('COUNT(DISTINCT student_id) as cnt')->where('status','Present')->get()->getRow()->cnt ?? 0;
        $withActivities    = $db->table('activities')->select('COUNT(DISTINCT student_id) as cnt')->whereIn('status',['Submitted','Reviewed'])->get()->getRow()->cnt ?? 0;
        $withEvaluation    = $db->table('evaluations')->select('COUNT(DISTINCT student_id) as cnt')->get()->getRow()->cnt ?? 0;

        return [
            'total_students'     => (int)$totalStudents,
            'placed_students'    => (int)$placedStudents,
            'completed_students' => (int)$completedStudents,
            'with_attendance'    => (int)$withAttendance,
            'with_activities'    => (int)$withActivities,
            'with_evaluation'    => (int)$withEvaluation,
            'completion_rate'    => $placedStudents > 0 ? round(($completedStudents/$placedStudents)*100,1) : 0,
        ];
    }
}
