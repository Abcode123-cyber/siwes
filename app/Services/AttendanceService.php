<?php namespace App\Services;

use App\Models\AttendanceModel;
use App\Models\PlacementModel;
use App\Models\StudentModel;
use App\Models\SiwesExerciseModel;

class AttendanceService
{
    // ─────────────────────────────────────────────────────────────────────
    // ELIGIBILITY ENGINE
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Full eligibility check — returns responseSuccess or responseError.
     */
    public function checkEligibility(int $studentId): array
    {
        // 1. Student exists & active
        $student = (new StudentModel())->find($studentId);
        if (!$student)         return responseError('Student record not found.');
        if (!$student['status']) return responseError('Your account is inactive. Contact your coordinator.');

        // 2. Approved placement exists
        $placement = (new PlacementModel())->getStudentApprovedPlacement($studentId);
        if (!$placement) return responseError('You do not have an approved placement. Contact your coordinator.');

        // 3. Supervisor assigned
        if (empty($placement['supervisor_id'])) {
            return responseError('No supervisor has been assigned to your placement yet.');
        }

        // 4. Active SIWES exercise
        $exercise = (new SiwesExerciseModel())->find($placement['siwes_exercise_id']);
        if (!$exercise || !$exercise['status']) {
            return responseError('There is no active SIWES exercise at this time.');
        }

        // 5. SIWES start date reached
        $today = date('Y-m-d');
        if ($today < $exercise['start_date']) {
            $daysLeft = (int) ceil((strtotime($exercise['start_date']) - time()) / 86400);
            return responseError("SIWES has not started yet. It begins on " . formatDate($exercise['start_date']) . " ({$daysLeft} day(s) remaining).");
        }

        // 6. SIWES end date not passed
        if ($today > $exercise['end_date']) {
            return responseError('SIWES has ended. Attendance can no longer be marked.');
        }

        // 7. Not already marked today
        $existing = (new AttendanceModel())->getTodayAttendance($studentId);
        if ($existing) {
            return responseError('Attendance has already been recorded today at ' . date('h:i A', strtotime($existing['check_in_time'])) . '.');
        }

        return responseSuccess('Eligible', [
            'placement'  => $placement,
            'exercise'   => $exercise,
            'student'    => $student,
        ]);
    }

    // ─────────────────────────────────────────────────────────────────────
    // GPS RADIUS VALIDATION
    // ─────────────────────────────────────────────────────────────────────

    public function validateLocation(float $studentLat, float $studentLng, float $orgLat, float $orgLng, int $radiusMeters): array
    {
        $distance = calculateDistance($studentLat, $studentLng, $orgLat, $orgLng);

        if ($distance > $radiusMeters) {
            logAudit('GPS_RADIUS_FAILED', sprintf(
                'Student is %.1fm from organization (allowed: %dm)', $distance, $radiusMeters
            ));
            return responseError(
                sprintf('You are outside the approved attendance area. Distance: %.0fm (allowed: %dm).', $distance, $radiusMeters),
            );
        }

        return responseSuccess('Location verified', ['distance' => round($distance, 2)]);
    }

    // ─────────────────────────────────────────────────────────────────────
    // SELFIE SAVE
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Decode base64 selfie string, save to disk, return filename.
     */
    public function saveSelfie(string $base64Data, int $studentId): array
    {
        // strip data URL prefix if present
        if (str_contains($base64Data, ',')) {
            [, $base64Data] = explode(',', $base64Data, 2);
        }

        $decoded = base64_decode($base64Data, true);
        if (!$decoded || strlen($decoded) < 1000) {
            return ['success' => false, 'message' => 'Invalid selfie image data.'];
        }

        if (strlen($decoded) > 5 * 1024 * 1024) {
            return ['success' => false, 'message' => 'Selfie image is too large (max 5MB).'];
        }

        $dir = WRITEPATH . 'uploads/attendance_photos/';
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        $filename = 'ATT_' . $studentId . '_' . date('Ymd_His') . '_' . rand(100, 999) . '.jpg';
        if (file_put_contents($dir . $filename, $decoded) === false) {
            return ['success' => false, 'message' => 'Failed to save selfie. Please try again.'];
        }

        return ['success' => true, 'filename' => $filename];
    }

    // ─────────────────────────────────────────────────────────────────────
    // SUBMIT ATTENDANCE
    // ─────────────────────────────────────────────────────────────────────

    public function submit(int $studentId, array $postData, string $base64Selfie): array
    {
        // 1. Eligibility check
        $eligible = $this->checkEligibility($studentId);
        if (!$eligible['status']) return $eligible;

        $placement = $eligible['data']['placement'];
        $exercise  = $eligible['data']['exercise'];

        // 2. GPS inputs
        $studentLat = (float)($postData['latitude']  ?? 0);
        $studentLng = (float)($postData['longitude'] ?? 0);
        $accuracy   = (float)($postData['accuracy']  ?? 0);

        if (!$studentLat || !$studentLng) {
            logAudit('GPS_MISSING', "Student #{$studentId} submitted attendance without GPS");
            return responseError('GPS coordinates are required. Please enable location access.');
        }

        // 3. Organisation coordinates
        $orgLat = (float)($placement['latitude']  ?? 0);
        $orgLng = (float)($placement['longitude'] ?? 0);

        if (!$orgLat || !$orgLng) {
            // No org coordinates — record attendance without radius check, flag it
            $distance = 0;
        } else {
            // 4. Radius validation
            $radius = (int)($exercise['attendance_radius'] ?? 100);
            $locCheck = $this->validateLocation($studentLat, $studentLng, $orgLat, $orgLng, $radius);
            if (!$locCheck['status']) {
                // Save rejected record so it's visible to supervisors
                (new AttendanceModel())->insert([
                    'student_id'       => $studentId,
                    'placement_id'     => $placement['id'],
                    'siwes_exercise_id'=> $exercise['id'],
                    'attendance_date'  => date('Y-m-d'),
                    'check_in_time'    => date('H:i:s'),
                    'latitude'         => $studentLat,
                    'longitude'        => $studentLng,
                    'accuracy'         => $accuracy,
                    'distance'         => $locCheck['data']['distance'] ?? 0,
                    'status'           => 'Rejected',
                    'rejection_reason' => $locCheck['message'],
                    'created_at'       => date('Y-m-d H:i:s'),
                ]);
                logAudit('ATTENDANCE_REJECTED', $locCheck['message']);
                return $locCheck;
            }
            $distance = $locCheck['data']['distance'];
        }

        // 5. Selfie
        if (empty(trim($base64Selfie))) {
            return responseError('A selfie photo is required to mark attendance.');
        }
        $selfieResult = $this->saveSelfie($base64Selfie, $studentId);
        if (!$selfieResult['success']) return responseError($selfieResult['message']);

        // 6. Save attendance
        (new AttendanceModel())->insert([
            'student_id'       => $studentId,
            'placement_id'     => $placement['id'],
            'siwes_exercise_id'=> $exercise['id'],
            'attendance_date'  => date('Y-m-d'),
            'check_in_time'    => date('H:i:s'),
            'latitude'         => $studentLat,
            'longitude'        => $studentLng,
            'accuracy'         => $accuracy,
            'distance'         => $distance,
            'attendance_photo' => $selfieResult['filename'],
            'status'           => 'Present',
            'created_at'       => date('Y-m-d H:i:s'),
        ]);

        logAudit('ATTENDANCE_SUBMITTED', "Student #{$studentId} marked attendance — distance: {$distance}m");

        return responseSuccess('Attendance recorded successfully.', [
            'time'     => date('h:i A'),
            'date'     => date('d M Y'),
            'distance' => round($distance, 1),
        ]);
    }

    // ─────────────────────────────────────────────────────────────────────
    // ANALYTICS HELPERS
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Compute analytics for a single student in their current exercise.
     */
    public function getStudentAnalytics(int $studentId, array $exercise): array
    {
        $model = new AttendanceModel();
        $exerciseId = $exercise['id'];

        $start    = new \DateTime($exercise['start_date']);
        $end      = new \DateTime(min($exercise['end_date'], date('Y-m-d')));
        $interval = new \DateInterval('P1D');
        $period   = new \DatePeriod($start, $interval, $end->modify('+1 day'));

        $totalWorkdays = 0;
        foreach ($period as $day) {
            $dow = (int)$day->format('N'); // 1=Mon … 7=Sun
            if ($dow <= 5) $totalWorkdays++;
        }

        $present = $model->countPresent($studentId, $exerciseId);
        $missed  = max(0, $totalWorkdays - $present);
        $pct     = $totalWorkdays > 0 ? round(($present / $totalWorkdays) * 100, 1) : 0;

        $thisMonth = $model->where('student_id', $studentId)
                           ->where('siwes_exercise_id', $exerciseId)
                           ->where('status', 'Present')
                           ->where('MONTH(attendance_date)', date('m'))
                           ->where('YEAR(attendance_date)',  date('Y'))
                           ->countAllResults();

        return [
            'total_present'       => $present,
            'total_workdays'      => $totalWorkdays,
            'missed'              => $missed,
            'percentage'          => $pct,
            'this_month_present'  => $thisMonth,
        ];
    }
}
