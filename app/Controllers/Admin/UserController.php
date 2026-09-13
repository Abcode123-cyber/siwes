<?php namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Services\StudentService;

class UserController extends BaseController {
    public function __construct() { helper('siwes'); }
    
    // ADMINISTRATORS
    public function administrators() { return view('admin/users/administrators',['title'=>'Administrators','admins'=>model('AdministratorModel')->findAll()]); }
    public function saveAdministrator() {
        $id = $this->request->getPost('id');
        $data = ['full_name'=>$this->request->getPost('full_name'),'email'=>$this->request->getPost('email'),'phone'=>$this->request->getPost('phone'),'status'=>1,'updated_at'=>date('Y-m-d H:i:s')];
        if ($id) { model('AdministratorModel')->update($id,$data); model('UserModel')->where('reference_id',$id)->where('user_type','admin')->update(null,['email'=>$data['email']]); }
        else {
            model('AdministratorModel')->insert(array_merge($data,['created_at'=>date('Y-m-d H:i:s')])); $aid=model('AdministratorModel')->getInsertID();
            model('UserModel')->insert(['username'=>strtolower(str_replace(' ','.',explode(' ',$data['full_name'])[0])).'_'.$aid,'email'=>$data['email'],'password'=>password_hash('Admin@1234',PASSWORD_DEFAULT),'user_type'=>'admin','reference_id'=>$aid,'is_active'=>1,'created_at'=>date('Y-m-d H:i:s')]);
        }
        return $this->response->setJSON(responseSuccess($id?'Administrator updated.':'Administrator created. Default password: Admin@1234'));
    }
    public function toggleAdmin(int $id) { $m=model('AdministratorModel'); $r=$m->find($id); $status=$r['status']?0:1; $m->update($id,['status'=>$status]); model('UserModel')->where('reference_id',$id)->where('user_type','admin')->update(null,['is_active'=>$status]); return $this->response->setJSON(responseSuccess('Status updated.')); }

    // COORDINATORS
    // public function coordinators() { return view('admin/users/coordinators',['title'=>'Coordinators','coordinators'=>model('CoordinatorModel')->getWithDepartment(),'departments'=>model('DepartmentModel')->where('status',1)->findAll()]); }
    
    public function coordinators() {
        return view('admin/users/coordinators', [
            'title'        => 'Coordinators',
            'coordinators' => model('CoordinatorModel')->getWithDepartment(),
            'departments'  => model('DepartmentModel')->where('status',1)->findAll(),
            'levels'       => model('LevelModel')->where('status',1)->orderBy('level_order')->findAll(),
            'study_modes'  => model('StudyModeModel')->where('status',1)->findAll(),
        ]);
    }
    // public function saveCoordinator() {
    //     $id = $this->request->getPost('id');
    //     $data = ['department_id'=>$this->request->getPost('department_id'),'full_name'=>$this->request->getPost('full_name'),'email'=>$this->request->getPost('email'),'phone'=>$this->request->getPost('phone'),'status'=>1,'updated_at'=>date('Y-m-d H:i:s')];
    //     if ($id) { model('CoordinatorModel')->update($id,$data); }
    //     else {
    //         model('CoordinatorModel')->insert(array_merge($data,['created_at'=>date('Y-m-d H:i:s')])); $cid=model('CoordinatorModel')->getInsertID();
    //         $uname='coord_'.strtolower(str_replace(' ','',explode(' ',$data['full_name'])[0])).'_'.$cid;
    //         model('UserModel')->insert(['username'=>$uname,'email'=>$data['email'],'password'=>password_hash('Coord@1234',PASSWORD_DEFAULT),'user_type'=>'coordinator','reference_id'=>$cid,'is_active'=>1,'created_at'=>date('Y-m-d H:i:s')]);
    //     }
    //     return $this->response->setJSON(responseSuccess($id?'Coordinator updated.':'Coordinator created. Default password: Coord@1234'));
    // }
    public function saveCoordinator() {
        $id = $this->request->getPost('id');
        $data = [
            'department_id'  => $this->request->getPost('department_id'),
            'level_id'       => $this->request->getPost('level_id') ?: null,
            'study_mode_id'  => $this->request->getPost('study_mode_id') ?: null,
            'full_name'      => $this->request->getPost('full_name'),
            'email'          => $this->request->getPost('email'),
            'phone'          => $this->request->getPost('phone'),
            'status'         => 1,
            'updated_at'     => date('Y-m-d H:i:s'),
        ];
        if ($id) {
            model('CoordinatorModel')->update($id, $data);
        } else {
            model('CoordinatorModel')->insert(array_merge($data, ['created_at' => date('Y-m-d H:i:s')]));
            $cid   = model('CoordinatorModel')->getInsertID();
            $uname = 'coord_' . strtolower(str_replace(' ', '', explode(' ', $data['full_name'])[0])) . '_' . $cid;
            model('UserModel')->insert(['username'=>$uname,'email'=>$data['email'],'password'=>password_hash('Coord@1234',PASSWORD_DEFAULT),'user_type'=>'coordinator','reference_id'=>$cid,'is_active'=>1,'created_at'=>date('Y-m-d H:i:s')]);
        }
        return $this->response->setJSON(responseSuccess($id ? 'Coordinator updated.' : 'Coordinator created. Default password: Coord@1234'));
    }
    public function toggleCoordinator(int $id) { $m=model('CoordinatorModel'); $r=$m->find($id); $status=$r['status']?0:1; $m->update($id,['status'=>$status]); model('UserModel')->where('reference_id',$id)->where('user_type','coordinator')->update(null,['is_active'=>$status]); return $this->response->setJSON(responseSuccess('Status updated.')); }

    // SUPERVISORS
    public function supervisors() {
        return view('admin/users/supervisors', [
            'title'       => 'Supervisors',
            'supervisors' => model('SupervisorModel')->orderBy('full_name')->findAll(),
        ]);
    }

    public function saveSupervisor() {
        $id      = $this->request->getPost('id');
        $staffNo = trim($this->request->getPost('staff_no') ?? '');
        $email   = trim($this->request->getPost('email') ?? '');
        $model   = model('SupervisorModel');

        // Uniqueness checks
        if ($staffNo && $model->isStaffNoDuplicate($staffNo, $id ? (int)$id : null))
            return $this->response->setJSON(responseError("Staff number '{$staffNo}' is already registered to another supervisor."));
        if ($email && $model->isEmailDuplicate($email, $id ? (int)$id : null))
            return $this->response->setJSON(responseError("Email '{$email}' is already registered to another supervisor."));

        $data = [
            'full_name'  => $this->request->getPost('full_name'),
            'email'      => $email,
            'phone'      => $this->request->getPost('phone'),
            'staff_no'   => $staffNo ?: null,
            'status'     => 1,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($id) {
            $model->update($id, $data);
            model('UserModel')->where('reference_id',$id)->where('user_type','supervisor')->update(null, ['email'=>$email]);
            return $this->response->setJSON(responseSuccess('Supervisor updated successfully.'));
        } else {
            $model->insert(array_merge($data, ['created_at' => date('Y-m-d H:i:s')]));
            $sid   = $model->getInsertID();
            $uname = 'sup_' . strtolower(str_replace([' ','/','\\'], '', $staffNo ?: explode(' ', $data['full_name'])[0])) . '_' . $sid;
            model('UserModel')->insert([
                'username'     => $uname,
                'email'        => $email,
                'password'     => password_hash('Sup@12345', PASSWORD_DEFAULT),
                'user_type'    => 'supervisor',
                'reference_id' => $sid,
                'is_active'    => 1,
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
            logAudit('SUPERVISOR_CREATED', "Supervisor '{$data['full_name']}' (staff_no: {$staffNo}) created");
            return $this->response->setJSON(responseSuccess('Supervisor created. Default password: Sup@12345'));
        }
    }

    public function toggleSupervisor(int $id) {
        $m = model('SupervisorModel');
        $r = $m->find($id);
        $status = $r['status'] ? 0 : 1;
        $m->update($id, ['status' => $status]);
        model('UserModel')->where('reference_id',$id)->where('user_type','supervisor')->update(null, ['is_active' => $status]);
        return $this->response->setJSON(responseSuccess('Status updated.'));
    }

    public function importSupervisors() {
        $file = $this->request->getFile('import_file');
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

        $supModel  = model('SupervisorModel');
        $userModel = model('UserModel');
        $created   = 0;
        $errorRows = [];

        foreach ($rows as $i => $row) {
            $rowNum    = $i + 2;
            $fullName  = trim($row['full_name']  ?? '');
            $staffNo   = trim($row['staff_no']   ?? '');
            $email     = trim($row['email']      ?? '');
            $phone     = trim($row['phone']      ?? '');
            $rowErrors = [];

            if (!$fullName) $rowErrors[] = 'Missing full_name';
            if (!$staffNo)  $rowErrors[] = 'Missing staff_no';
            if (!$email)    $rowErrors[] = 'Missing email';

            if (empty($rowErrors)) {
                if ($supModel->isStaffNoDuplicate($staffNo))
                    $rowErrors[] = "Staff number '{$staffNo}' already exists";
                if ($email && $supModel->isEmailDuplicate($email))
                    $rowErrors[] = "Email '{$email}' already exists";
            }

            if (!empty($rowErrors)) {
                $row['_row']   = $rowNum;
                $row['_error'] = implode(' | ', $rowErrors);
                $errorRows[]   = $row;
                continue;
            }

            $supModel->insert([
                'full_name'  => $fullName,
                'staff_no'   => $staffNo,
                'email'      => $email,
                'phone'      => $phone ?: null,
                'status'     => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $sid   = $supModel->getInsertID();
            $uname = 'sup_' . strtolower(str_replace([' ','/','\\'], '', $staffNo)) . '_' . $sid;
            $userModel->insert([
                'username'     => $uname,
                'email'        => $email,
                'password'     => password_hash('Sup@12345', PASSWORD_DEFAULT),
                'user_type'    => 'supervisor',
                'reference_id' => $sid,
                'is_active'    => 1,
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
            $created++;
        }

        logAudit('SUPERVISOR_IMPORT', "Imported {$created} supervisors, " . count($errorRows) . " failed");

        $errorCsv = null;
        if (!empty($errorRows)) {
            $cols  = ['_row','full_name','staff_no','email','phone','_error'];
            $lines = [implode(',', $cols)];
            foreach ($errorRows as $er)
                $lines[] = implode(',', array_map(fn($c) => '"'.str_replace('"','""',$er[$c]??'').'"', $cols));
            $errorCsv = implode("\n", $lines);
        }

        return $this->response->setJSON(responseSuccess(
            "{$created} supervisor(s) imported. " . count($errorRows) . " row(s) had errors.",
            ['created' => $created, 'error_count' => count($errorRows), 'error_csv' => $errorCsv]
        ));
    }

    public function downloadSupervisorTemplate() {
        $csv  = "full_name,staff_no,email,phone\n";
        $csv .= "Dr. James Smith,STAFF/001,james.smith@university.edu.ng,08012345678\n";
        $csv .= "Prof. Ada Johnson,STAFF/002,ada.johnson@university.edu.ng,08098765432\n";
        return $this->response
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="supervisors_import_template.csv"')
            ->setBody($csv);
    }
    // STUDENTS
    public function students() {
        return view('admin/users/students',['title'=>'Students','students'=>model('StudentModel')->select('students.*, departments.name as department_name, levels.name as level_name')->join('departments','departments.id=students.department_id','left')->join('levels','levels.id=students.level_id','left')->findAll(),'departments'=>model('DepartmentModel')->where('status',1)->findAll(),'faculties'=>model('FacultyModel')->where('status',1)->findAll(),'programmes'=>model('ProgrammeModel')->where('status',1)->findAll(),'levels'=>model('LevelModel')->where('status',1)->orderBy('level_order')->findAll(),'study_modes'=>model('StudyModeModel')->where('status',1)->findAll(),'sessions'=>model('AcademicSessionModel')->where('status',1)->findAll()]);
    }
    public function saveStudent() {
        $id = $this->request->getPost('id');
        $data = ['matric_no'=>$this->request->getPost('matric_no'),'surname'=>$this->request->getPost('surname'),'first_name'=>$this->request->getPost('first_name'),'other_name'=>$this->request->getPost('other_name'),'gender'=>$this->request->getPost('gender'),'email'=>$this->request->getPost('email'),'phone'=>$this->request->getPost('phone'),'faculty_id'=>$this->request->getPost('faculty_id'),'department_id'=>$this->request->getPost('department_id'),'programme_id'=>$this->request->getPost('programme_id'),'level_id'=>$this->request->getPost('level_id'),'study_mode_id'=>$this->request->getPost('study_mode_id'),'academic_session_id'=>$this->request->getPost('academic_session_id'),'updated_at'=>date('Y-m-d H:i:s')];
        $result = $id ? (model('StudentModel')->update($id,$data) ? responseSuccess('Student updated.') : responseError('Update failed.')) : (new StudentService())->create(array_merge($data,['status'=>1,'created_at'=>date('Y-m-d H:i:s')]));
        return $this->response->setJSON($result);
    }
    public function viewStudent(int $id) { return view('admin/users/student_profile',['title'=>'Student Profile','student'=>model('StudentModel')->getFullProfile($id),'placement'=>model('PlacementModel')->getStudentApprovedPlacement($id)]); }
    
    public function toggleStudent(int $id) { $m=model('StudentModel'); $r=$m->find($id); $status=$r['status']?0:1; $m->update($id,['status'=>$status]); model('UserModel')->where('reference_id',$id)->where('user_type','student')->update(null,['is_active'=>$status]); return $this->response->setJSON(responseSuccess('Status updated.')); }

    public function deleteStudent(int $id) {
        helper('siwes');
        $db = \Config\Database::connect();

        // Check for any existing transactions
        $tables = [
            'attendance'              => 'student_id',
            'activities'              => 'student_id',
            'placements'              => 'student_id',
            'organization_requests'   => 'student_id',
            'supervisor_allocations'  => 'student_id',
            'evaluations'             => 'student_id',
        ];

        $student = model('StudentModel')->find($id);
        if (!$student) return $this->response->setJSON(responseError('Student not found.'));

        foreach ($tables as $table => $col) {
            // Check table exists first
            try {
                $count = $db->table($table)->where($col, $id)->countAllResults();
                if ($count > 0) {
                    return $this->response->setJSON(responseError(
                        "Cannot delete {$student['surname']} {$student['first_name']} ({$student['matric_no']}) — they have existing records in the system ({$table})."
                    ));
                }
            } catch (\Exception $e) {
                // Table might not exist yet — skip
                continue;
            }
        }

        // Safe to delete — remove user account first
        model('UserModel')->where('reference_id', $id)->where('user_type', 'student')->delete();

        // Delete student
        model('StudentModel')->delete($id);

        logAudit('STUDENT_DELETED', "Student #{$id} ({$student['matric_no']}) deleted");
        return $this->response->setJSON(responseSuccess("Student {$student['surname']} {$student['first_name']} deleted successfully."));
    }

    public function importStudents() {
        $file = $this->request->getFile('import_file');
        if (!$file || !$file->isValid()) {
            return $this->response->setJSON(responseError('Please upload a valid CSV file.'));
        }
        if (strtolower($file->getClientExtension()) !== 'csv') {
            return $this->response->setJSON(responseError('Only CSV files are supported.'));
        }
        $sessionId = $this->request->getPost('session_id');
        if (!$sessionId) {
            return $this->response->setJSON(responseError('Please select an academic session.'));
        }

        // Read CSV safely
        $rows = [];
        $handle = fopen($file->getTempName(), 'r');
        if ($handle === false) {
            return $this->response->setJSON(responseError('Could not read the uploaded file.'));
        }
        // Handle BOM (Excel CSVs often have BOM at start)
        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") rewind($handle);

        $headers = fgetcsv($handle);
        if (!$headers) {
            fclose($handle);
            return $this->response->setJSON(responseError('CSV file is empty or has no headers.'));
        }
        // Trim headers
        $headers = array_map('trim', $headers);

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) === count($headers)) {
                $rows[] = array_combine($headers, array_map('trim', $row));
            }
        }
        fclose($handle);

        if (empty($rows)) {
            return $this->response->setJSON(responseError('No data rows found in the CSV file.'));
        }

        return $this->response->setJSON((new StudentService())->importFromArray($rows, (int)$sessionId));
    }

    public function downloadImportTemplate(){
        $headers = ['matric_no','surname','first_name','other_name','gender','email','phone','faculty_id','department_id','programme_id','level_id','study_mode_id'];
        $csv = implode(',', $headers) . "\n";
        $csv .= "CSC/2024/001,Doe,John,Middle,Male,john@email.com,08012345678,1,1,1,1,1\n";
        return $this->response
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="students_import_template.csv"')
            ->setBody($csv);
    }

    public function downloadReferenceData(){
        $csv  = "=== FACULTIES ===\n";
        $csv .= "faculty_id,faculty_name\n";
        foreach (model('FacultyModel')->where('status',1)->orderBy('name')->findAll() as $r)
            $csv .= "{$r['id']},\"{$r['name']}\"\n";

        $csv .= "\n=== DEPARTMENTS ===\n";
        $csv .= "department_id,department_name,faculty_id,faculty_name\n";
        foreach (model('DepartmentModel')->select('departments.*,faculties.name as faculty_name')->join('faculties','faculties.id=departments.faculty_id','left')->where('departments.status',1)->orderBy('departments.name')->findAll() as $r)
            $csv .= "{$r['id']},\"{$r['name']}\",{$r['faculty_id']},\"{$r['faculty_name']}\"\n";

        $csv .= "\n=== PROGRAMMES ===\n";
        $csv .= "programme_id,programme_name,department_id,department_name\n";
        foreach (model('ProgrammeModel')->select('programmes.*,departments.name as department_name')->join('departments','departments.id=programmes.department_id','left')->where('programmes.status',1)->orderBy('programmes.name')->findAll() as $r)
            $csv .= "{$r['id']},\"{$r['name']}\",{$r['department_id']},\"{$r['department_name']}\"\n";

        $csv .= "\n=== LEVELS ===\n";
        $csv .= "level_id,level_name\n";
        foreach (model('LevelModel')->where('status',1)->orderBy('level_order')->findAll() as $r)
            $csv .= "{$r['id']},\"{$r['name']}\"\n";

        $csv .= "\n=== STUDY MODES ===\n";
        $csv .= "study_mode_id,study_mode_name\n";
        foreach (model('StudyModeModel')->where('status',1)->findAll() as $r)
            $csv .= "{$r['id']},\"{$r['name']}\"\n";

        $csv .= "\n=== ACADEMIC SESSIONS ===\n";
        $csv .= "session_id,session_name,is_current\n";
        foreach (model('AcademicSessionModel')->where('status',1)->orderBy('session_name','DESC')->findAll() as $r)
            $csv .= "{$r['id']},\"{$r['session_name']}\",\"" . ($r['is_current'] ? 'CURRENT SESSION' : '') . "\"\n";

        return $this->response
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="siwes_reference_data.csv"')
            ->setBody($csv);
    }
}