<?php namespace App\Services;

use App\Models\EvaluationModel;
use App\Models\PlacementModel;
use App\Models\AttendanceModel;
use App\Models\ActivityModel;

class EvaluationService
{
    public function checkEligibility(int $studentId, int $supervisorId): array
    {
        $placement = (new PlacementModel())->getStudentApprovedPlacement($studentId);
        if (!$placement) return responseError('Student does not have an approved placement.');
        if ($placement['supervisor_id'] != $supervisorId) return responseError('You are not assigned as supervisor for this student.');

        $attendanceCount = (new AttendanceModel())->where('student_id',$studentId)->where('status','Present')->countAllResults();
        if ($attendanceCount === 0) return responseError('Student has no attendance records yet.');

        $activityCount = (new ActivityModel())->where('student_id',$studentId)->whereIn('status',['Submitted','Reviewed'])->countAllResults();
        if ($activityCount === 0) return responseError('Student has no submitted activities yet.');

        return responseSuccess('Eligible', ['placement' => $placement]);
    }

    public function save(int $supervisorId, array $data, string $action = 'draft'): array
    {
        $studentId = (int)($data['student_id'] ?? 0);
        if (!$studentId) return responseError('Student is required.');

        $eligible = $this->checkEligibility($studentId, $supervisorId);
        if (!$eligible['status']) return $eligible;
        $placement = $eligible['data']['placement'];

        $attendanceScore = (float)($data['attendance_score'] ?? 0);
        $activityScore   = (float)($data['activity_score']   ?? 0);
        if ($attendanceScore < 0 || $attendanceScore > 100) return responseError('Attendance score must be 0–100.');
        if ($activityScore   < 0 || $activityScore   > 100) return responseError('Activity score must be 0–100.');

        $totalScore = round(($attendanceScore + $activityScore) / 2, 2);
        $model      = new EvaluationModel();
        $existing   = $model->where('student_id',$studentId)->where('placement_id',$placement['id'])->first();

        if ($existing && $existing['status'] === 'Completed')
            return responseError('This evaluation has been completed and is now read-only.');

        $record = [
            'student_id'       => $studentId,
            'placement_id'     => $placement['id'],
            'supervisor_id'    => $supervisorId,
            'attendance_score' => $attendanceScore,
            'activity_score'   => $activityScore,
            'total_score'      => $totalScore,
            'remarks'          => trim($data['remarks'] ?? ''),
            'recommendation'   => $data['recommendation'] ?? null,
            'status'           => $action === 'submit' ? 'Submitted' : 'Draft',
            'updated_at'       => date('Y-m-d H:i:s'),
        ];
        if ($action === 'submit') $record['submitted_at'] = date('Y-m-d H:i:s');

        if ($existing) {
            $model->update($existing['id'], $record);
            $id = $existing['id'];
        } else {
            $record['created_at'] = date('Y-m-d H:i:s');
            $model->insert($record);
            $id = $model->getInsertID();
        }

        logAudit('EVALUATION_' . strtoupper($action), "Evaluation for student #{$studentId} — {$record['status']}");

        // Notify student on submit
        if ($action === 'submit') {
            $u = model('UserModel')->where('reference_id',$studentId)->where('user_type','student')->first();
            if ($u) sendNotification('student',$u['id'],'Evaluation Submitted','Your supervisor has submitted your SIWES evaluation.');
        }

        return responseSuccess('Evaluation ' . ($action === 'submit' ? 'submitted' : 'saved') . ' successfully.', ['id' => $id, 'total_score' => $totalScore]);
    }

    public function complete(int $evaluationId): array
    {
        $model = new EvaluationModel();
        $eval  = $model->find($evaluationId);
        if (!$eval) return responseError('Evaluation not found.');
        if ($eval['status'] !== 'Submitted') return responseError('Only submitted evaluations can be completed.');

        $model->update($evaluationId, ['status' => 'Completed', 'completed_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);

        // Mark placement as Completed
        model('PlacementModel')->update($eval['placement_id'], ['status' => 'Completed']);

        $u = model('UserModel')->where('reference_id',$eval['student_id'])->where('user_type','student')->first();
        if ($u) sendNotification('student',$u['id'],'SIWES Evaluation Completed','Your SIWES evaluation has been officially completed. Congratulations!');

        logAudit('EVALUATION_COMPLETED', "Evaluation #{$evaluationId} completed — student #{$eval['student_id']}");
        return responseSuccess('Evaluation completed. SIWES status updated.');
    }
}
