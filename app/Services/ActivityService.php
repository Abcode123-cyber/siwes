<?php namespace App\Services;

use App\Models\ActivityModel;
use App\Models\ActivityFileModel;
use App\Models\PlacementModel;
use App\Models\StudentModel;
use App\Models\SiwesExerciseModel;

class ActivityService
{
    // ─── Allowed file types ───────────────────────────────────────────
    private const IMAGE_TYPES = ['jpg','jpeg','png','webp'];
    private const VIDEO_TYPES = ['mp4','webm'];
    private const IMAGE_MIMES = ['image/jpeg','image/png','image/webp'];
    private const VIDEO_MIMES = ['video/mp4','video/webm'];
    private const MAX_IMAGE_SIZE = 10 * 1024 * 1024; // 10 MB
    private const MAX_VIDEO_SIZE = 100 * 1024 * 1024; // 100 MB

    // ─── ELIGIBILITY ENGINE ───────────────────────────────────────────

    public function checkEligibility(int $studentId): array
    {
        $student = (new StudentModel())->find($studentId);
        if (!$student)          return responseError('Student record not found.');
        if (!$student['status']) return responseError('Your account is inactive.');

        $placement = (new PlacementModel())->getStudentApprovedPlacement($studentId);
        if (!$placement) return responseError('No approved placement found. Contact your coordinator.');

        $exercise = (new SiwesExerciseModel())->find($placement['siwes_exercise_id']);
        if (!$exercise || !$exercise['status']) return responseError('No active SIWES exercise.');

        $today = date('Y-m-d');
        if ($today < $exercise['start_date'])
            return responseError('SIWES has not started yet. It begins on ' . formatDate($exercise['start_date']) . '.');
        if ($today > $exercise['end_date'])
            return responseError('SIWES has ended. Activity submission is closed.');

        return responseSuccess('Eligible', [
            'placement' => $placement,
            'exercise'  => $exercise,
            'student'   => $student,
        ]);
    }

    // ─── CREATE / UPDATE ACTIVITY ─────────────────────────────────────

    public function save(int $studentId, array $data, string $action = 'draft', ?int $activityId = null): array
    {
        $eligible = $this->checkEligibility($studentId);
        if (!$eligible['status']) return $eligible;

        $placement = $eligible['data']['placement'];
        $exercise  = $eligible['data']['exercise'];

        // Validate required fields
        if (empty(trim($data['title'] ?? '')))
            return responseError('Activity title is required.');
        if (empty(trim($data['description'] ?? '')))
            return responseError('Activity description is required.');
        if (empty($data['activity_date']))
            return responseError('Activity date is required.');

        // Date must be within exercise range
        if ($data['activity_date'] < $exercise['start_date'] || $data['activity_date'] > $exercise['end_date'])
            return responseError('Activity date must be within the SIWES exercise period (' . formatDate($exercise['start_date']) . ' – ' . formatDate($exercise['end_date']) . ').');

        // Future dates not allowed
        if ($data['activity_date'] > date('Y-m-d'))
            return responseError('Activity date cannot be in the future.');

        $status = $action === 'submit' ? 'Submitted' : 'Draft';
        $model  = new ActivityModel();

        $record = [
            'student_id'        => $studentId,
            'placement_id'      => $placement['id'],
            'siwes_exercise_id' => $exercise['id'],
            'activity_date'     => $data['activity_date'],
            'title'             => trim($data['title']),
            'work_category_id'  => $data['work_category_id'] ?: null,
            'description'       => trim($data['description']),
            'learning_outcome'  => trim($data['learning_outcome'] ?? ''),
            'status'            => $status,
            'updated_at'        => date('Y-m-d H:i:s'),
        ];

        if ($action === 'submit') $record['submitted_at'] = date('Y-m-d H:i:s');

        if ($activityId) {
            // Editing — only drafts can be edited
            $existing = $model->find($activityId);
            if (!$existing) return responseError('Activity not found.');
            if ($existing['student_id'] != $studentId) return responseError('Access denied.');
            if ($existing['status'] !== 'Draft') return responseError('Only draft activities can be edited.');
            $model->update($activityId, $record);
            logAudit('ACTIVITY_' . strtoupper($action), "Activity #{$activityId} {$status}");
            return responseSuccess('Activity ' . ($action === 'submit' ? 'submitted' : 'saved') . ' successfully.', ['id' => $activityId]);
        } else {
            $record['created_at'] = date('Y-m-d H:i:s');
            $model->insert($record);
            $id = $model->getInsertID();
            logAudit('ACTIVITY_CREATED', "Activity #{$id} created ({$status})");
            return responseSuccess('Activity ' . ($action === 'submit' ? 'submitted' : 'saved as draft') . ' successfully.', ['id' => $id]);
        }
    }

    // ─── SUBMIT EXISTING DRAFT ────────────────────────────────────────

    public function submitDraft(int $studentId, int $activityId): array
    {
        $model    = new ActivityModel();
        $activity = $model->find($activityId);
        if (!$activity) return responseError('Activity not found.');
        if ($activity['student_id'] != $studentId) return responseError('Access denied.');
        if ($activity['status'] !== 'Draft') return responseError('Only draft activities can be submitted.');

        $model->update($activityId, ['status' => 'Submitted', 'submitted_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
        logAudit('ACTIVITY_SUBMITTED', "Activity #{$activityId} submitted");
        return responseSuccess('Activity submitted successfully.');
    }

    // ─── FILE UPLOAD ──────────────────────────────────────────────────

    public function uploadFiles(int $activityId, int $studentId, array $files): array
    {
        $activity = (new ActivityModel())->find($activityId);
        if (!$activity) return responseError('Activity not found.');
        if ($activity['student_id'] != $studentId) return responseError('Access denied.');

        $uploaded = 0;
        $errors   = [];
        $fileModel = new ActivityFileModel();
        $uploadDir = WRITEPATH . 'uploads/activity_files/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        foreach ($files as $file) {
            if (!$file->isValid() || $file->hasMoved()) continue;

            $ext  = strtolower($file->getClientExtension());
            $mime = strtolower($file->getMimeType());
            $size = $file->getSize();
            $orig = $file->getClientName();

            // Determine type
            if (in_array($ext, self::IMAGE_TYPES) && in_array($mime, self::IMAGE_MIMES)) {
                $type = 'image';
                if ($size > self::MAX_IMAGE_SIZE) { $errors[] = "{$orig}: Image exceeds 10MB limit."; continue; }
            } elseif (in_array($ext, self::VIDEO_TYPES) && in_array($mime, self::VIDEO_MIMES)) {
                $type = 'video';
                if ($size > self::MAX_VIDEO_SIZE) { $errors[] = "{$orig}: Video exceeds 100MB limit."; continue; }
            } else {
                $errors[] = "{$orig}: Unsupported file type. Allowed: jpg, jpeg, png, webp, mp4, webm.";
                continue;
            }

            $newName = 'ACT_' . $activityId . '_' . time() . '_' . rand(100,999) . '.' . $ext;
            $file->move($uploadDir, $newName);

            $fileModel->insert([
                'activity_id' => $activityId,
                'file_name'   => $orig,
                'file_path'   => $newName,
                'file_type'   => $type,
                'file_size'   => $size,
                'mime_type'   => $mime,
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
            $uploaded++;
        }

        if ($uploaded === 0 && !empty($errors))
            return responseError('No files uploaded. ' . implode(' ', $errors));

        logAudit('ACTIVITY_FILES_UPLOADED', "{$uploaded} file(s) uploaded to activity #{$activityId}");
        return responseSuccess("{$uploaded} file(s) uploaded successfully.", ['errors' => $errors, 'uploaded' => $uploaded]);
    }

    // ─── SUPERVISOR REVIEW ────────────────────────────────────────────

    public function review(int $activityId, int $supervisorId, string $newStatus): array
    {
        $model    = new ActivityModel();
        $activity = $model->find($activityId);
        if (!$activity) return responseError('Activity not found.');
        if ($activity['status'] === 'Draft') return responseError('Cannot review a draft activity.');

        if (!in_array($newStatus, ['Reviewed','Requires Attention']))
            return responseError('Invalid status.');

        $model->update($activityId, [
            'status'      => $newStatus,
            'reviewed_at' => date('Y-m-d H:i:s'),
            'reviewed_by' => $supervisorId,
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);

        logAudit('ACTIVITY_REVIEWED', "Activity #{$activityId} marked as {$newStatus} by supervisor #{$supervisorId}");

        // Notify student
        $u = model('UserModel')->where('reference_id',$activity['student_id'])->where('user_type','student')->first();
        if ($u) sendNotification('student',$u['id'],'Activity ' . $newStatus,
            "Your activity \"{$activity['title']}\" has been marked as: {$newStatus}.");

        return responseSuccess("Activity marked as {$newStatus}.");
    }

    // ─── SUPERVISOR FEEDBACK ──────────────────────────────────────────

    public function addFeedback(int $activityId, int $supervisorId, string $type, string $text): array
    {
        $activity = (new ActivityModel())->find($activityId);
        if (!$activity) return responseError('Activity not found.');
        if (empty(trim($text))) return responseError('Feedback text is required.');
        if (!in_array($type, ['Comment','Recommendation','Clarification'])) return responseError('Invalid feedback type.');

        model('FeedbackModel')->insert([
            'activity_id'   => $activityId,
            'supervisor_id' => $supervisorId,
            'student_id'    => $activity['student_id'],
            'feedback_type' => $type,
            'feedback_text' => trim($text),
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        $u = model('UserModel')->where('reference_id',$activity['student_id'])->where('user_type','student')->first();
        if ($u) sendNotification('student',$u['id'],'New Feedback on Activity',
            "Your supervisor left a {$type} on your activity \"{$activity['title']}\".");

        logAudit('FEEDBACK_CREATED', "Supervisor #{$supervisorId} added {$type} on activity #{$activityId}");
        return responseSuccess('Feedback submitted successfully.');
    }

    // ─── COMPLIANCE ENGINE ────────────────────────────────────────────

    public function getComplianceLevel(int $submitted, int $weeksSinceStart): string
    {
        if ($weeksSinceStart <= 0) return 'N/A';
        $expected = $weeksSinceStart * 5; // 5 working days/week
        $ratio    = $submitted / max(1, $expected);
        if ($ratio >= 0.8) return 'Good';
        if ($ratio >= 0.5) return 'Moderate';
        return 'Poor';
    }
}
