<?php namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Services\AttendanceService;
use App\Models\AttendanceModel;
use App\Models\PlacementModel;
use App\Models\SiwesExerciseModel;
use App\Models\StudentModel;

class AttendanceController extends BaseController
{
    public function __construct() { helper('siwes'); }

    /** Main attendance check-in page */
    public function index()
    {
        $studentId = currentUser()['reference_id'];
        $student   = (new StudentModel())->getFullProfile($studentId);
        $svc       = new AttendanceService();

        $eligibility  = $svc->checkEligibility($studentId);
        $todayRecord  = (new AttendanceModel())->getTodayAttendance($studentId);
        $placement    = (new PlacementModel())->getStudentApprovedPlacement($studentId);
        $exercise     = $placement ? (new SiwesExerciseModel())->find($placement['siwes_exercise_id']) : null;

        // Countdown data
        $countdown = null;
        if ($exercise && date('Y-m-d') < $exercise['start_date']) {
            $diff = strtotime($exercise['start_date']) - time();
            $countdown = [
                'days'    => floor($diff / 86400),
                'hours'   => floor(($diff % 86400) / 3600),
                'minutes' => floor(($diff % 3600) / 60),
                'seconds' => $diff % 60,
            ];
        }

        $analytics = null;
        if ($exercise) {
            $analytics = $svc->getStudentAnalytics($studentId, $exercise);
        }

        return view('student/attendance', [
            'title'       => 'Mark Attendance',
            'student'     => $student,
            'eligibility' => $eligibility,
            'today_record'=> $todayRecord,
            'placement'   => $placement,
            'exercise'    => $exercise,
            'countdown'   => $countdown,
            'analytics'   => $analytics,
            'notifications'      => model('NotificationModel')->getUserNotifications('student', currentUser()['id']),
            'unread_notifications' => model('NotificationModel')->getUnreadCount('student', currentUser()['id']),
        ]);
    }

    /** AJAX — eligibility pre-check before camera opens */
    public function checkEligibility()
    {
        $studentId = currentUser()['reference_id'];
        return $this->response->setJSON((new AttendanceService())->checkEligibility($studentId));
    }

    /** AJAX — submit attendance (GPS + selfie) */
    public function submit()
    {
        $studentId = currentUser()['reference_id'];
        $selfie    = $this->request->getPost('selfie_data') ?? '';
        $result    = (new AttendanceService())->submit(
            $studentId,
            [
                'latitude'  => $this->request->getPost('latitude'),
                'longitude' => $this->request->getPost('longitude'),
                'accuracy'  => $this->request->getPost('accuracy'),
            ],
            $selfie
        );
        return $this->response->setJSON($result);
    }

    /** Attendance history page */
    public function history()
    {
        $studentId = currentUser()['reference_id'];
        $month     = (int)($this->request->getGet('month') ?? date('m'));
        $year      = (int)($this->request->getGet('year')  ?? date('Y'));

        $placement = (new PlacementModel())->getStudentApprovedPlacement($studentId);
        $exercise  = $placement ? (new SiwesExerciseModel())->find($placement['siwes_exercise_id']) : null;
        $records   = (new AttendanceModel())->getStudentHistory($studentId, $month, $year);
        $analytics = $exercise ? (new AttendanceService())->getStudentAnalytics($studentId, $exercise) : null;

        // Build calendar data
        $calendarDays = [];
        if ($month && $year) {
            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
            $attendanceMap = [];
            foreach ($records as $r) {
                $day = (int)date('j', strtotime($r['attendance_date']));
                $attendanceMap[$day] = $r['status'];
            }
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $d);
                $dow = date('N', strtotime($dateStr));
                $calendarDays[] = [
                    'day'      => $d,
                    'date'     => $dateStr,
                    'weekday'  => $dow,
                    'status'   => $attendanceMap[$d] ?? ($dow <= 5 && $dateStr < date('Y-m-d') ? 'Missing' : 'Future'),
                    'is_weekend' => $dow > 5,
                ];
            }
        }

        return view('student/attendance_history', [
            'title'        => 'Attendance History',
            'records'      => $records,
            'analytics'    => $analytics,
            'exercise'     => $exercise,
            'month'        => $month,
            'year'         => $year,
            'calendar_days'=> $calendarDays,
            'notifications'      => model('NotificationModel')->getUserNotifications('student', currentUser()['id']),
            'unread_notifications' => model('NotificationModel')->getUnreadCount('student', currentUser()['id']),
        ]);
    }
}
