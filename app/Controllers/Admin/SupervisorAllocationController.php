<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SupervisorAllocationModel;
use App\Models\StudentModel;
use App\Models\SupervisorModel;

class SupervisorAllocationController extends BaseController
{
    public function __construct() { helper('siwes'); }

    private function notif(): array {
        return [
            'notifications'        => model('NotificationModel')->getUserNotifications('admin', currentUser()['reference_id']),
            'unread_notifications' => model('NotificationModel')->getUnreadCount('admin', currentUser()['reference_id']),
        ];
    }

    public function index()
    {
        $currentSession = model('AcademicSessionModel')->getCurrent();
        $sessionId      = $this->request->getGet('session_id') ?? ($currentSession['id'] ?? null);

        $supervisors = model('SupervisorModel')->where('status',1)->orderBy('full_name')->findAll();
        $departments = model('DepartmentModel')->where('status',1)->orderBy('name')->findAll();
        $levels      = model('LevelModel')->where('status',1)->orderBy('level_order')->findAll();
        $sessions    = model('AcademicSessionModel')->where('status',1)->orderBy('session_name','DESC')->findAll();

        $supervisorLoad = [];
        foreach ($supervisors as $sv) {
            $supervisorLoad[$sv['id']] = [
                'name'     => $sv['full_name'],
                'email'    => $sv['email'],
                'staff_no' => $sv['staff_no'] ?? '',
                'count'    => model('SupervisorAllocationModel')->where('supervisor_id',$sv['id'])->countAllResults(),
            ];
        }

        $studentQuery = model('StudentModel')
            ->select('students.*, departments.name as department_name, levels.name as level_name, study_modes.name as study_mode_name, academic_sessions.session_name')
            ->join('departments',       'departments.id = students.department_id',          'left')
            ->join('levels',            'levels.id = students.level_id',                   'left')
            ->join('study_modes',       'study_modes.id = students.study_mode_id',         'left')
            ->join('academic_sessions', 'academic_sessions.id = students.academic_session_id','left')
            ->where('students.status', 1);
        if ($sessionId) $studentQuery->where('students.academic_session_id', $sessionId);
        $students = $studentQuery->orderBy('students.surname','ASC')->findAll();

        $allocModel = new SupervisorAllocationModel();
        foreach ($students as &$s) {
            $alloc = $allocModel->getByStudent($s['id']);
            $s['supervisor_name']  = $alloc['supervisor_name']  ?? null;
            $s['supervisor_email'] = $alloc['supervisor_email'] ?? null;
            $s['supervisor_reg']   = $alloc['supervisor_reg']   ?? null;
            $s['supervisor_id']    = $alloc['supervisor_id']    ?? null;
            $s['allocation_id']    = $alloc['id']               ?? null;
            $s['placement_status'] = $this->getPlacementStatus($s['id']);
        }
        unset($s);

        $total      = count($students);
        $assigned   = count(array_filter($students, fn($s) => !empty($s['supervisor_id'])));
        $unassigned = $total - $assigned;

        return view('admin/supervisor_allocation/index', array_merge($this->notif(), [
            'title'           => 'Supervisor Allocation',
            'students'        => $students,
            'supervisors'     => $supervisors,
            'departments'     => $departments,
            'levels'          => $levels,
            'sessions'        => $sessions,
            'session_id'      => $sessionId,
            'current_session' => $currentSession,
            'total'           => $total,
            'assigned'        => $assigned,
            'unassigned'      => $unassigned,
            'supervisor_load' => $supervisorLoad,
        ]));
    }

    private function getPlacementStatus(int $studentId): string {
        $p = model('PlacementModel')->getStudentApprovedPlacement($studentId);
        if (!$p) return 'No Placement';
        return $p['status'];
    }

    public function getStudentDetails(int $studentId)
    {
        $student   = model('StudentModel')->getFullProfile($studentId);
        $alloc     = (new SupervisorAllocationModel())->getByStudent($studentId);
        $placement = model('PlacementModel')->getStudentApprovedPlacement($studentId);
        return $this->response->setJSON(responseSuccess('OK', [
            'student'    => $student,
            'allocation' => $alloc,
            'placement'  => $placement,
        ]));
    }

    public function assignSingle()
    {
        $studentId    = (int)$this->request->getPost('student_id');
        $supervisorId = (int)$this->request->getPost('supervisor_id');

        if (!$studentId || !$supervisorId)
            return $this->response->setJSON(responseError('Student and supervisor are required.'));

        $student    = model('StudentModel')->find($studentId);
        $supervisor = model('SupervisorModel')->find($supervisorId);
        if (!$student)    return $this->response->setJSON(responseError('Student not found.'));
        if (!$supervisor) return $this->response->setJSON(responseError('Supervisor not found.'));

        $allocModel = new SupervisorAllocationModel();
        $existing   = $allocModel->getByStudent($studentId);

        if ($existing) {
            $allocModel->update($existing['id'], [
                'supervisor_id' => $supervisorId,
                'allocated_by'  => currentUser()['reference_id'],
                'allocated_at'  => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);
        } else {
            $allocModel->insert([
                'student_id'    => $studentId,
                'supervisor_id' => $supervisorId,
                'allocated_by'  => currentUser()['reference_id'],
                'allocated_at'  => date('Y-m-d H:i:s'),
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);
        }

        $u = model('UserModel')->where('reference_id',$studentId)->where('user_type','student')->first();
        if ($u) sendNotification('student',$u['id'],'Supervisor Assigned',"Supervisor {$supervisor['full_name']} has been assigned to you.");
        logAudit('SUPERVISOR_ALLOCATED',"Supervisor '{$supervisor['full_name']}' assigned to student #{$studentId}");

        return $this->response->setJSON(responseSuccess('Supervisor assigned successfully.', [
            'supervisor_name'  => $supervisor['full_name'],
            'supervisor_email' => $supervisor['email'],
            'supervisor_id'    => $supervisorId,
        ]));
    }

    public function assignBulk()
    {
        $studentIds   = $this->request->getPost('student_ids') ?? [];
        $supervisorId = (int)$this->request->getPost('supervisor_id');

        if (empty($studentIds)) return $this->response->setJSON(responseError('No students selected.'));
        if (!$supervisorId)     return $this->response->setJSON(responseError('Please select a supervisor.'));

        $supervisor = model('SupervisorModel')->find($supervisorId);
        if (!$supervisor) return $this->response->setJSON(responseError('Supervisor not found.'));

        $allocModel = new SupervisorAllocationModel();
        $count = 0; $results = [];
        foreach ($studentIds as $sid) {
            $sid      = (int)$sid;
            $existing = $allocModel->getByStudent($sid);
            if ($existing) {
                $allocModel->update($existing['id'], ['supervisor_id'=>$supervisorId,'allocated_by'=>currentUser()['reference_id'],'allocated_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
            } else {
                $allocModel->insert(['student_id'=>$sid,'supervisor_id'=>$supervisorId,'allocated_by'=>currentUser()['reference_id'],'allocated_at'=>date('Y-m-d H:i:s'),'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
            }
            $u = model('UserModel')->where('reference_id',$sid)->where('user_type','student')->first();
            if ($u) sendNotification('student',$u['id'],'Supervisor Assigned',"Supervisor {$supervisor['full_name']} has been assigned to you.");
            $results[] = ['student_id'=>$sid,'supervisor_name'=>$supervisor['full_name'],'supervisor_id'=>$supervisorId];
            $count++;
        }

        logAudit('BULK_SUPERVISOR_ALLOCATED',"Supervisor '{$supervisor['full_name']}' bulk assigned to {$count} students");
        return $this->response->setJSON(responseSuccess("{$count} student(s) assigned to {$supervisor['full_name']} successfully.", ['results'=>$results]));
    }

    public function removeSupervisor()
    {
        $studentId = (int)$this->request->getPost('student_id');
        if (!$studentId) return $this->response->setJSON(responseError('Student ID required.'));

        $allocModel = new SupervisorAllocationModel();
        $existing   = $allocModel->getByStudent($studentId);
        if (!$existing) return $this->response->setJSON(responseError('No supervisor allocation found for this student.'));

        $allocModel->delete($existing['id']);
        logAudit('SUPERVISOR_ALLOCATION_REMOVED',"Supervisor removed from student #{$studentId}");
        return $this->response->setJSON(responseSuccess('Supervisor removed successfully.'));
    }

    public function loadTableData()
    {
        $sessionId      = $this->request->getPost('session_id');
        $deptId         = $this->request->getPost('department_id');
        $levelId        = $this->request->getPost('level_id');
        $assignedFilter = $this->request->getPost('assigned');

        $q = model('StudentModel')
            ->select('students.*, departments.name as department_name, levels.name as level_name, study_modes.name as study_mode_name')
            ->join('departments', 'departments.id = students.department_id','left')
            ->join('levels',      'levels.id = students.level_id','left')
            ->join('study_modes', 'study_modes.id = students.study_mode_id','left')
            ->where('students.status',1);
        if ($sessionId) $q->where('students.academic_session_id', $sessionId);
        if ($deptId)    $q->where('students.department_id',       $deptId);
        if ($levelId)   $q->where('students.level_id',            $levelId);
        $students = $q->orderBy('students.surname','ASC')->findAll();

        $allocModel = new SupervisorAllocationModel();
        $rows = [];
        foreach ($students as $s) {
            $alloc    = $allocModel->getByStudent($s['id']);
            $hasSuper = !empty($alloc['supervisor_id']);
            if ($assignedFilter === 'yes' && !$hasSuper) continue;
            if ($assignedFilter === 'no'  && $hasSuper)  continue;
            $rows[] = [
                'id'               => $s['id'],
                'surname'          => $s['surname'],
                'first_name'       => $s['first_name'],
                'matric_no'        => $s['matric_no'],
                'department_name'  => $s['department_name']  ?? '--',
                'level_name'       => $s['level_name']       ?? '--',
                'study_mode_name'  => $s['study_mode_name']  ?? '--',
                'placement_status' => $this->getPlacementStatus($s['id']),
                'supervisor_id'    => $alloc['supervisor_id']    ?? null,
                'supervisor_name'  => $alloc['supervisor_name']  ?? null,
                'supervisor_email' => $alloc['supervisor_email'] ?? null,
                'allocation_id'    => $alloc['id']               ?? null,
            ];
        }

        // return $this->response->setJSON(responseSuccess('OK', $rows));
        return $this->response->setJSON([
            'status'    => true,
            'message'   => 'OK',
            'data'      => $rows,
            'csrf_hash' => csrf_hash(),
        ]);
    }

    public function autoPreview()
    {
        $result = $this->runAutoAllocation($this->request->getPost(), preview: true);
        return $this->response->setJSON(responseSuccess('Preview ready.', $result));
    }

    public function autoApply()
    {
        $result = $this->runAutoAllocation($this->request->getPost(), preview: false);
        if (!empty($result['error'])) return $this->response->setJSON(responseError($result['error']));
        logAudit('AUTO_SUPERVISOR_ALLOCATION',"Auto allocation: {$result['assigned']} assigned, {$result['skipped']} skipped");
        return $this->response->setJSON(responseSuccess("Auto allocation complete. {$result['assigned']} assigned, {$result['skipped']} skipped.", $result));
    }

    private function runAutoAllocation(array $criteria, bool $preview = true): array
    {
        $sessionId      = $criteria['session_id']         ?? null;
        $deptId         = $criteria['dept_id']            ?? null;
        $levelId        = $criteria['level_id']           ?? null;
        $modeId         = $criteria['mode_id']            ?? null;
        $maxPerSup      = max(1,(int)($criteria['max_per_supervisor'] ?? 10));
        $method         = $criteria['method']             ?? 'round_robin';
        $onlyUnassigned = ($criteria['only_unassigned']   ?? '1') === '1';
        $supIds         = $criteria['supervisor_ids']     ?? [];

        $q = model('StudentModel')->where('status',1);
        if ($sessionId) $q->where('academic_session_id', $sessionId);
        if ($deptId)    $q->where('department_id',       $deptId);
        if ($levelId)   $q->where('level_id',            $levelId);
        if ($modeId)    $q->where('study_mode_id',       $modeId);
        $students = $q->findAll();

        if (empty($students))
            return ['assigned'=>0,'skipped'=>0,'preview'=>[],'load_map'=>[],'total_eligible'=>0,'error'=>'No students found matching the selected filters.'];

        $allocModel = new SupervisorAllocationModel();

        if ($onlyUnassigned) {
            $students = array_values(array_filter($students, fn($s) => !$allocModel->getByStudent($s['id'])));
            if (empty($students))
                return ['assigned'=>0,'skipped'=>0,'preview'=>[],'load_map'=>[],'total_eligible'=>0,'error'=>'All students in this selection already have supervisors assigned. Toggle off "Only assign unassigned" to reassign.'];
        }

        $supQuery = model('SupervisorModel')->where('status',1);
        if (!empty($supIds)) $supQuery->whereIn('id', $supIds);
        $supervisors = $supQuery->orderBy('full_name')->findAll();

        if (empty($supervisors))
            return ['assigned'=>0,'skipped'=>0,'preview'=>[],'load_map'=>[],'total_eligible'=>count($students),'error'=>'No active supervisors found. Please select at least one supervisor.'];

        $loadMap = [];
        foreach ($supervisors as $sv) {
            $loadMap[$sv['id']] = ['name'=>$sv['full_name'],'email'=>$sv['email'],'current'=>$allocModel->where('supervisor_id',$sv['id'])->countAllResults(),'new'=>0,'students'=>[]];
        }

        $allAtCapacity = true;
        foreach ($loadMap as $e) { if ($e['current'] < $maxPerSup) { $allAtCapacity = false; break; } }
        if ($allAtCapacity)
            return ['assigned'=>0,'skipped'=>0,'preview'=>[],'load_map'=>$loadMap,'total_eligible'=>count($students),'error'=>"All supervisors are at maximum capacity ({$maxPerSup} students each). Increase the maximum or add more supervisors."];

        $assigned = 0; $skipped = 0; $previewRows = [];
        $supIdList = array_keys($loadMap);

        if ($method === 'round_robin') {
            $pointer = 0; $total = count($supIdList);
            foreach ($students as $s) {
                $tries = 0; $ok = false;
                while ($tries < $total) {
                    $sid = $supIdList[$pointer % $total]; $pointer++; $tries++;
                    if (($loadMap[$sid]['current'] + $loadMap[$sid]['new']) < $maxPerSup) {
                        $loadMap[$sid]['new']++;
                        $loadMap[$sid]['students'][] = ['student_id'=>$s['id'],'name'=>$s['surname'].' '.$s['first_name'],'matric'=>$s['matric_no']];
                        $previewRows[] = ['student_id'=>$s['id'],'student'=>$s['surname'].' '.$s['first_name'],'matric'=>$s['matric_no'],'supervisor'=>$loadMap[$sid]['name'],'supervisor_id'=>$sid];
                        $assigned++; $ok = true; break;
                    }
                }
                if (!$ok) $skipped++;
            }
        } else {
            foreach ($students as $s) {
                $ok = false;
                foreach ($supIdList as $sid) {
                    if (($loadMap[$sid]['current'] + $loadMap[$sid]['new']) < $maxPerSup) {
                        $loadMap[$sid]['new']++;
                        $loadMap[$sid]['students'][] = ['student_id'=>$s['id'],'name'=>$s['surname'].' '.$s['first_name'],'matric'=>$s['matric_no']];
                        $previewRows[] = ['student_id'=>$s['id'],'student'=>$s['surname'].' '.$s['first_name'],'matric'=>$s['matric_no'],'supervisor'=>$loadMap[$sid]['name'],'supervisor_id'=>$sid];
                        $assigned++; $ok = true; break;
                    }
                }
                if (!$ok) $skipped++;
            }
        }

        if (!$preview) {
            foreach ($previewRows as $row) {
                $existing = $allocModel->getByStudent($row['student_id']);
                if ($existing) {
                    $allocModel->update($existing['id'],['supervisor_id'=>$row['supervisor_id'],'allocated_by'=>currentUser()['reference_id'],'allocated_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
                } else {
                    $allocModel->insert(['student_id'=>$row['student_id'],'supervisor_id'=>$row['supervisor_id'],'allocated_by'=>currentUser()['reference_id'],'allocated_at'=>date('Y-m-d H:i:s'),'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
                }
                $u = model('UserModel')->where('reference_id',$row['student_id'])->where('user_type','student')->first();
                if ($u) sendNotification('student',$u['id'],'Supervisor Assigned',"Supervisor {$row['supervisor']} has been assigned to you.");
            }
        }

        return ['assigned'=>$assigned,'skipped'=>$skipped,'preview'=>$previewRows,'load_map'=>$loadMap,'total_eligible'=>count($students)];
    }

    public function uploadAllocation()
    {
        $file = $this->request->getFile('allocation_file');
        if (!$file || !$file->isValid())
            return $this->response->setJSON(responseError('Please upload a valid CSV file.'));
        if (strtolower($file->getClientExtension()) !== 'csv')
            return $this->response->setJSON(responseError('Only CSV files are supported.'));

        $handle  = fopen($file->getTempName(), 'r');
        $bom     = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") rewind($handle);
        $headers = array_map('trim', fgetcsv($handle));
        $rows    = [];
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) === count($headers))
                $rows[] = array_combine($headers, array_map('trim', $row));
        }
        fclose($handle);

        if (empty($rows)) return $this->response->setJSON(responseError('No data rows found in CSV.'));

        $allocModel = new SupervisorAllocationModel();
        $assigned = 0; $errorRows = [];

        foreach ($rows as $i => $row) {
            $rowNum     = $i + 2;
            $matric     = trim($row['matric_no']             ?? '');
            $supRegNo   = trim($row['supervisor_reg_number'] ?? '');
            $supEmail   = trim($row['supervisor_email']      ?? '');
            $reallocate = trim($row['reallocate']            ?? '0');
            $rowErrors  = [];

            if (!$matric)                 $rowErrors[] = 'Missing matric_no';
            if (!$supEmail && !$supRegNo) $rowErrors[] = 'Missing supervisor_email or supervisor_reg_number';

            if (empty($rowErrors)) {
                $student = model('StudentModel')->where('matric_no', $matric)->first();
                if (!$student) {
                    $rowErrors[] = "Student not found with matric_no '{$matric}'";
                } else {
                    $supervisor = null;
                    if ($supEmail)                 $supervisor = model('SupervisorModel')->where('email',    $supEmail)->first();
                    if (!$supervisor && $supRegNo) $supervisor = model('SupervisorModel')->where('staff_no', $supRegNo)->first();

                    if (!$supervisor) {
                        $rowErrors[] = "Supervisor not found" . ($supEmail ? " with email '{$supEmail}'" : '') . ($supRegNo ? " or reg number '{$supRegNo}'" : '');
                    } else {
                        $existing = $allocModel->getByStudent($student['id']);
                        if ($existing && $reallocate !== '1') {
                            $rowErrors[] = "Student '{$matric}' is already allocated to '{$existing['supervisor_name']}'. Set reallocate column to 1 to override.";
                        } else {
                            if ($existing) {
                                $allocModel->update($existing['id'],['supervisor_id'=>$supervisor['id'],'allocated_by'=>currentUser()['reference_id'],'allocated_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
                            } else {
                                $allocModel->insert(['student_id'=>$student['id'],'supervisor_id'=>$supervisor['id'],'allocated_by'=>currentUser()['reference_id'],'allocated_at'=>date('Y-m-d H:i:s'),'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
                            }
                            $u = model('UserModel')->where('reference_id',$student['id'])->where('user_type','student')->first();
                            if ($u) sendNotification('student',$u['id'],'Supervisor Assigned',"Supervisor {$supervisor['full_name']} has been assigned to you.");
                            $assigned++;
                        }
                    }
                }
            }

            if (!empty($rowErrors)) {
                $row['_row']   = $rowNum;
                $row['_error'] = implode(' | ', $rowErrors);
                $errorRows[]   = $row;
            }
        }

        logAudit('CSV_SUPERVISOR_ALLOCATION',"CSV allocation: {$assigned} assigned, ".count($errorRows)." failed");

        $errorCsv = null;
        if (!empty($errorRows)) {
            $cols  = ['_row','matric_no','supervisor_reg_number','supervisor_email','reallocate','_error'];
            $lines = [implode(',', $cols)];
            foreach ($errorRows as $er)
                $lines[] = implode(',', array_map(fn($c) => '"'.str_replace('"','""',$er[$c]??'').'"', $cols));
            $errorCsv = implode("\n", $lines);
        }

        return $this->response->setJSON(responseSuccess(
            "{$assigned} allocation(s) successful. ".count($errorRows)." row(s) failed.",
            ['assigned'=>$assigned,'error_count'=>count($errorRows),'error_csv'=>$errorCsv]
        ));
    }

    public function downloadTemplate()
    {
        $csv  = "matric_no,supervisor_reg_number,supervisor_email,reallocate\n";
        $csv .= "CSC/2024/001,STAFF/001,supervisor@university.edu.ng,0\n";
        $csv .= "CSC/2024/002,,supervisor2@university.edu.ng,1\n";
        return $this->response
            ->setHeader('Content-Type','text/csv')
            ->setHeader('Content-Disposition','attachment; filename="supervisor_allocation_template.csv"')
            ->setBody($csv);
    }
}