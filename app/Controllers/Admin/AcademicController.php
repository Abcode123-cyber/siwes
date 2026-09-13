<?php namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class AcademicController extends BaseController {
    public function __construct() { helper('siwes'); }
    
    // FACULTIES
    public function faculties() { return view('admin/academic/faculties', ['title'=>'Faculties','faculties'=>model('FacultyModel')->orderBy('name')->findAll()]); }
    public function saveFaculty() {
        $id = $this->request->getPost('id');
        $data = ['name'=>$this->request->getPost('name'),'code'=>$this->request->getPost('code'),'status'=>1,'updated_at'=>date('Y-m-d H:i:s')];
        $id ? model('FacultyModel')->update($id,$data) : model('FacultyModel')->insert(array_merge($data,['created_at'=>date('Y-m-d H:i:s')]));
        return $this->response->setJSON(responseSuccess($id?'Faculty updated.':'Faculty created.'));
    }
    public function toggleFaculty(int $id) { $m=model('FacultyModel'); $r=$m->find($id); $m->update($id,['status'=>$r['status']?0:1]); return $this->response->setJSON(responseSuccess('Status updated.')); }

    // DEPARTMENTS
    public function departments() { return view('admin/academic/departments',['title'=>'Departments','departments'=>model('DepartmentModel')->getWithFaculty(),'faculties'=>model('FacultyModel')->where('status',1)->findAll()]); }
    public function saveDepartment() {
        $id = $this->request->getPost('id');
        $data = ['faculty_id'=>$this->request->getPost('faculty_id'),'name'=>$this->request->getPost('name'),'code'=>$this->request->getPost('code'),'status'=>1,'updated_at'=>date('Y-m-d H:i:s')];
        $id ? model('DepartmentModel')->update($id,$data) : model('DepartmentModel')->insert(array_merge($data,['created_at'=>date('Y-m-d H:i:s')]));
        return $this->response->setJSON(responseSuccess($id?'Department updated.':'Department created.'));
    }
    public function toggleDepartment(int $id) { $m=model('DepartmentModel'); $r=$m->find($id); $m->update($id,['status'=>$r['status']?0:1]); return $this->response->setJSON(responseSuccess('Status updated.')); }

    // PROGRAMMES
    public function programmes() { return view('admin/academic/programmes',['title'=>'Programmes','programmes'=>model('ProgrammeModel')->getWithDepartment(),'departments'=>model('DepartmentModel')->where('status',1)->findAll()]); }
    public function saveProgramme() {
        $id = $this->request->getPost('id');
        $data = ['department_id'=>$this->request->getPost('department_id'),'name'=>$this->request->getPost('name'),'code'=>$this->request->getPost('code'),'status'=>1,'updated_at'=>date('Y-m-d H:i:s')];
        $id ? model('ProgrammeModel')->update($id,$data) : model('ProgrammeModel')->insert(array_merge($data,['created_at'=>date('Y-m-d H:i:s')]));
        return $this->response->setJSON(responseSuccess($id?'Programme updated.':'Programme created.'));
    }
    public function toggleProgramme(int $id) { $m=model('ProgrammeModel'); $r=$m->find($id); $m->update($id,['status'=>$r['status']?0:1]); return $this->response->setJSON(responseSuccess('Status updated.')); }

    // LEVELS
    public function levels() { return view('admin/academic/levels',['title'=>'Levels','levels'=>model('LevelModel')->orderBy('level_order')->findAll()]); }
    public function saveLevel() {
        $id = $this->request->getPost('id');
        $data = ['name'=>$this->request->getPost('name'),'level_order'=>$this->request->getPost('level_order'),'status'=>1,'updated_at'=>date('Y-m-d H:i:s')];
        $id ? model('LevelModel')->update($id,$data) : model('LevelModel')->insert(array_merge($data,['created_at'=>date('Y-m-d H:i:s')]));
        return $this->response->setJSON(responseSuccess($id?'Level updated.':'Level created.'));
    }
    public function toggleLevel(int $id) { $m=model('LevelModel'); $r=$m->find($id); $m->update($id,['status'=>$r['status']?0:1]); return $this->response->setJSON(responseSuccess('Status updated.')); }

    // STUDY MODES
    public function studyModes() { return view('admin/academic/study_modes',['title'=>'Study Modes','modes'=>model('StudyModeModel')->findAll()]); }
    public function saveStudyMode() {
        $id = $this->request->getPost('id');
        $data = ['name'=>$this->request->getPost('name'),'code'=>$this->request->getPost('code'),'status'=>1];
        $id ? model('StudyModeModel')->update($id,$data) : model('StudyModeModel')->insert($data);
        return $this->response->setJSON(responseSuccess($id?'Study mode updated.':'Study mode created.'));
    }
    public function toggleStudyMode(int $id) { $m=model('StudyModeModel'); $r=$m->find($id); $m->update($id,['status'=>$r['status']?0:1]); return $this->response->setJSON(responseSuccess('Status updated.')); }

    // SESSIONS
    public function sessions() { return view('admin/academic/sessions',['title'=>'Academic Sessions','sessions'=>model('AcademicSessionModel')->orderBy('session_name','DESC')->findAll()]); }
    public function saveSession() {
        $id = $this->request->getPost('id');
        $data = ['session_name'=>$this->request->getPost('session_name'),'status'=>1,'updated_at'=>date('Y-m-d H:i:s')];
        $id ? model('AcademicSessionModel')->update($id,$data) : model('AcademicSessionModel')->insert(array_merge($data,['created_at'=>date('Y-m-d H:i:s')]));
        return $this->response->setJSON(responseSuccess($id?'Session updated.':'Session created.'));
    }
    public function setCurrentSession(int $id) { 
        model('AcademicSessionModel')->setCurrentSession($id); 
        return $this->response->setJSON(responseSuccess('Current session updated.')); 
    }

    public function departmentsByFaculty(int $facultyId) {
        $depts = model('DepartmentModel')->where(['faculty_id' => $facultyId, 'status' => 1])->orderBy('name')->findAll();
        return $this->response->setJSON(['status' => true, 'data' => $depts]);
    }

    public function programmesByDepartment(int $deptId) {
        $progs = model('ProgrammeModel')->where(['department_id' => $deptId, 'status' => 1])->orderBy('name')->findAll();
        return $this->response->setJSON(['status' => true, 'data' => $progs]);
    }
}
