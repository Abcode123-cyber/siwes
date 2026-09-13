<?php namespace App\Controllers\Supervisor;

use App\Controllers\BaseController;
use App\Models\AttendanceModel;
use App\Models\PlacementModel;
use App\Models\StudentModel;

class AttendanceController extends BaseController
{
    public function __construct() { helper('siwes'); }

    public function index()
    {
        $supervisorId = currentUser()['reference_id'];
        $request      = $this->request;

        $dateFrom  = $request->getGet('date_from') ?? date('Y-m-01');
        $dateTo    = $request->getGet('date_to')   ?? date('Y-m-d');
        $studentId = (int)($request->getGet('student_id') ?? 0);

        // Students assigned to this supervisor
        $placements = (new PlacementModel())
            ->select('placements.student_id, students.surname, students.first_name, students.matric_no')
            ->join('students', 'students.id = placements.student_id', 'left')
            ->where('placements.supervisor_id', $supervisorId)
            ->findAll();

        $records = (new AttendanceModel())->getSupervisorAttendance(
            $supervisorId,
            $dateFrom,
            $dateTo,
            $studentId ?: null
        );

        return view('supervisor/attendance', [
            'title'       => 'Attendance Monitoring',
            'records'     => $records,
            'placements'  => $placements,
            'date_from'   => $dateFrom,
            'date_to'     => $dateTo,
            'student_id'  => $studentId,
            'notifications'        => model('NotificationModel')->getUserNotifications('supervisor', currentUser()['id']),
            'unread_notifications' => model('NotificationModel')->getUnreadCount('supervisor', currentUser()['id']),
        ]);
    }

    /** AJAX — serve attendance photo */
    public function photo(string $filename)
    {
        $path = WRITEPATH . 'uploads/attendance_photos/' . basename($filename);
        if (!file_exists($path)) {
            return $this->response->setStatusCode(404)->setBody('Not found');
        }
        return $this->response
            ->setHeader('Content-Type', 'image/jpeg')
            ->setBody(file_get_contents($path));
    }
}
