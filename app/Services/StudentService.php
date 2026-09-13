<?php namespace App\Services;
use App\Models\StudentModel;
use App\Models\UserModel;

class StudentService {
    public function create(array $data): array {
        $sm = new StudentModel();
        $um = model('UserModel');

        if ($sm->where('matric_no', $data['matric_no'])->first())
            return responseError("Matric number '{$data['matric_no']}' already exists.");

        $sm->insert($data);
        $sid = $sm->getInsertID();

        // Username: matric without slashes/spaces, lowercase
        $uname   = strtolower(str_replace(['/', '\\', ' '], '', $data['matric_no']));
        $email   = $data['email'] ?? $uname . '@student.edu.ng';
        $surname = $data['surname'] ?? 'student';

        $um->insert([
            'username'         => $uname,
            'email'            => $email,
            // Password = surname (plain stored temporarily — checked case-insensitively)
            // We store a hash of surname lowercase for consistency
            'password'         => password_hash(strtolower($surname), PASSWORD_DEFAULT),
            'password_changed' => 0,
            'user_type'        => 'student',
            'reference_id'     => $sid,
            'is_active'        => 1,
            'created_at'       => date('Y-m-d H:i:s'),
        ]);

        return responseSuccess('Student created. Default password is their surname.', ['id' => $sid]);
    }

    public function importFromArray(array $rows, int $sessionId): array {
        $sm = new StudentModel();
        $um = model('UserModel');
        $created   = 0;
        $errorRows = [];

        // Pre-load reference data for validation
        $db          = \Config\Database::connect();
        $faculties   = array_column($db->table('faculties')->where('status',1)->get()->getResultArray(),   null, 'id');
        $departments = array_column($db->table('departments')->where('status',1)->get()->getResultArray(), null, 'id');
        $programmes  = array_column($db->table('programmes')->where('status',1)->get()->getResultArray(),  null, 'id');
        $levels      = array_column($db->table('levels')->where('status',1)->get()->getResultArray(),      null, 'id');
        $modes       = array_column($db->table('study_modes')->where('status',1)->get()->getResultArray(), null, 'id');

        foreach ($rows as $i => $row) {
            $rowNum    = $i + 2;
            $rowErrors = [];

            $matric    = trim($row['matric_no']    ?? '');
            $surname   = trim($row['surname']      ?? '');
            $fname     = trim($row['first_name']   ?? '');
            $facultyId = (int)($row['faculty_id']    ?? 0);
            $deptId    = (int)($row['department_id'] ?? 0);
            $progId    = (int)($row['programme_id']  ?? 0);
            $levelId   = (int)($row['level_id']      ?? 0);
            $modeId    = (int)($row['study_mode_id'] ?? 0);

            if (!$matric)  $rowErrors[] = 'Missing matric_no';
            if (!$surname) $rowErrors[] = 'Missing surname';
            if (!$fname)   $rowErrors[] = 'Missing first_name';

            if ($matric && $sm->where('matric_no', $matric)->first())
                $rowErrors[] = "Matric no '{$matric}' already exists";

            if (!$facultyId || !isset($faculties[$facultyId]))
                $rowErrors[] = "Invalid faculty_id '{$facultyId}'";

            if (!$deptId || !isset($departments[$deptId])) {
                $rowErrors[] = "Invalid department_id '{$deptId}'";
            } elseif ($facultyId && isset($faculties[$facultyId]) && $departments[$deptId]['faculty_id'] != $facultyId) {
                $rowErrors[] = "Department '{$departments[$deptId]['name']}' does not belong to Faculty '{$faculties[$facultyId]['name']}'";
            }

            if (!$progId || !isset($programmes[$progId])) {
                $rowErrors[] = "Invalid programme_id '{$progId}'";
            } elseif ($deptId && isset($departments[$deptId]) && $programmes[$progId]['department_id'] != $deptId) {
                $rowErrors[] = "Programme '{$programmes[$progId]['name']}' does not belong to Department '{$departments[$deptId]['name']}'";
            }

            if (!$levelId || !isset($levels[$levelId]))
                $rowErrors[] = "Invalid level_id '{$levelId}'";
            if (!$modeId || !isset($modes[$modeId]))
                $rowErrors[] = "Invalid study_mode_id '{$modeId}'";

            if (!empty($rowErrors)) {
                $row['_error'] = implode(' | ', $rowErrors);
                $row['_row']   = $rowNum;
                $errorRows[]   = $row;
                continue;
            }

            $sm->insert([
                'matric_no'          => $matric,
                'surname'            => $surname,
                'first_name'         => $fname,
                'other_name'         => trim($row['other_name'] ?? ''),
                'gender'             => trim($row['gender']     ?? ''),
                'email'              => trim($row['email']      ?? '') ?: null,
                'phone'              => trim($row['phone']      ?? '') ?: null,
                'faculty_id'         => $facultyId,
                'department_id'      => $deptId,
                'programme_id'       => $progId,
                'level_id'           => $levelId,
                'study_mode_id'      => $modeId,
                'academic_session_id'=> $sessionId,
                'status'             => 1,
                'created_at'         => date('Y-m-d H:i:s'),
            ]);
            $sid   = $sm->getInsertID();
            $uname = strtolower(str_replace(['/', '\\', ' '], '', $matric));
            $email = trim($row['email'] ?? '') ?: $uname . '@student.edu.ng';

            $um->insert([
                'username'         => $uname,
                'email'            => $email,
                // Password = surname (case-insensitive check at login)
                'password'         => password_hash(strtolower($surname), PASSWORD_DEFAULT),
                'password_changed' => 0,
                'user_type'        => 'student',
                'reference_id'     => $sid,
                'is_active'        => 1,
                'created_at'       => date('Y-m-d H:i:s'),
            ]);
            $created++;
        }

        logAudit('STUDENT_IMPORT', "Imported {$created} students, " . count($errorRows) . " failed");

        $errorCsv = null;
        if (!empty($errorRows)) {
            $cols  = ['_row','matric_no','surname','first_name','other_name','gender','email','phone','faculty_id','department_id','programme_id','level_id','study_mode_id','_error'];
            $lines = [implode(',', $cols)];
            foreach ($errorRows as $er) {
                $lines[] = implode(',', array_map(fn($c) => '"'.str_replace('"','""',$er[$c]??'').'"', $cols));
            }
            $errorCsv = implode("\n", $lines);
        }

        return responseSuccess(
            "{$created} student(s) imported. " . count($errorRows) . " row(s) had errors.",
            ['created' => $created, 'error_count' => count($errorRows), 'error_csv' => $errorCsv]
        );
    }
}