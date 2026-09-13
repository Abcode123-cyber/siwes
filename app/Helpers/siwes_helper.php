<?php

function currentUser(): ?array {
    $session = session();
    if (!$session->has('user_id')) return null;
    return [
        'id'           => $session->get('user_id'),
        'user_type'    => $session->get('user_type'),
        'reference_id' => $session->get('reference_id'),
        'full_name'    => $session->get('full_name'),
        'email'        => $session->get('email'),
    ];
}

function isLoggedIn(): bool { return session()->has('user_id'); }

function responseSuccess(string $message, array $data = []): array {
    return ['status' => true, 'message' => $message, 'data' => $data];
}

function responseError(string $message): array {
    return ['status' => false, 'message' => $message];
}

function formatDate(string $date, string $format = 'd M Y'): string {
    return $date ? date($format, strtotime($date)) : '--';
}

function generateReference(string $prefix = 'REF'): string {
    return $prefix . date('YmdHis') . rand(100, 999);
}

function uploadFile(array $file, string $uploadPath, array $allowedTypes = ['jpg','jpeg','png','webp']): array {
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedTypes)) {
        return ['success' => false, 'message' => 'File type not allowed.'];
    }
    if ($file['size'] > 10 * 1024 * 1024) {
        return ['success' => false, 'message' => 'File size exceeds 10MB limit.'];
    }
    $newName = generateReference('FILE') . '.' . $ext;
    $fullPath = WRITEPATH . 'uploads/' . $uploadPath;
    if (!is_dir($fullPath)) mkdir($fullPath, 0755, true);
    if (!move_uploaded_file($file['tmp_name'], $fullPath . $newName)) {
        return ['success' => false, 'message' => 'File upload failed.'];
    }
    return ['success' => true, 'filename' => $newName, 'path' => $uploadPath . $newName];
}

function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float {
    $earthRadius = 6371000;
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat/2)*sin($dLat/2) + cos(deg2rad($lat1))*cos(deg2rad($lat2))*sin($dLon/2)*sin($dLon/2);
    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    return $earthRadius * $c;
}

function getSiwesStatus(int $studentId, int $levelId): array {
    $db = \Config\Database::connect();
    $exercise = model('SiwesExerciseModel')->getActive();
    if (!$exercise) {
        return ['status' => 'no_exercise', 'label' => 'No Active SIWES Exercise', 'color' => 'secondary'];
    }
    $eligibleLevels = $db->table('siwes_exercise_levels')->where('siwes_exercise_id', $exercise['id'])->get()->getResultArray();
    $eligibleLevelIds = array_column($eligibleLevels, 'level_id');
    if (!in_array($levelId, $eligibleLevelIds)) {
        return ['status' => 'not_eligible', 'label' => 'Not Eligible', 'color' => 'secondary', 'exercise' => $exercise];
    }
    $placement = model('PlacementModel')->where('student_id', $studentId)->where('siwes_exercise_id', $exercise['id'])->first();
    if (!$placement) {
        return ['status' => 'awaiting_placement', 'label' => 'Awaiting Placement', 'color' => 'warning', 'exercise' => $exercise];
    }
    if ($placement['status'] === 'Pending') {
        return ['status' => 'placement_pending', 'label' => 'Placement Pending Approval', 'color' => 'info', 'exercise' => $exercise, 'placement' => $placement];
    }
    if ($placement['status'] === 'Rejected') {
        return ['status' => 'placement_rejected', 'label' => 'Placement Rejected', 'color' => 'danger', 'exercise' => $exercise, 'placement' => $placement];
    }
    $today = date('Y-m-d');
    if ($placement['status'] === 'Approved') {
        if ($today < $exercise['start_date']) {
            return ['status' => 'starts_soon', 'label' => 'SIWES Starts Soon', 'color' => 'info', 'exercise' => $exercise, 'placement' => $placement];
        }
        if ($today > $exercise['end_date']) {
            return ['status' => 'completed', 'label' => 'SIWES Completed', 'color' => 'success', 'exercise' => $exercise, 'placement' => $placement];
        }
        return ['status' => 'active', 'label' => 'SIWES Active', 'color' => 'success', 'exercise' => $exercise, 'placement' => $placement];
    }
    if ($placement['status'] === 'Completed') {
        return ['status' => 'completed', 'label' => 'SIWES Completed', 'color' => 'success', 'exercise' => $exercise, 'placement' => $placement];
    }
    return ['status' => 'unknown', 'label' => 'Unknown', 'color' => 'secondary'];
}

function logAudit(string $action, string $description = ''): void {
    $user = currentUser();
    model('AuditLogModel')->insert([
        'user_type'   => $user ? $user['user_type'] : null,
        'user_id'     => $user ? $user['id'] : null,
        'action'      => $action,
        'description' => $description,
        'ip_address'  => service('request')->getIPAddress(),
        'created_at'  => date('Y-m-d H:i:s'),
    ]);
}

function sendNotification(string $userType, int $userId, string $title, string $message): void {
    model('NotificationModel')->insert([
        'user_type'  => $userType,
        'user_id'    => $userId,
        'title'      => $title,
        'message'    => $message,
        'is_read'    => 0,
        'created_at' => date('Y-m-d H:i:s'),
    ]);
}
