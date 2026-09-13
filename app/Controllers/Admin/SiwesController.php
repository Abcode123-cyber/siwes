<?php namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class SiwesController extends BaseController {
    public function __construct() { helper('siwes'); }

    public function exercises() {
        return view('admin/siwes/exercises', [
            'title'    => 'SIWES Exercises',
            'exercises'=> model('SiwesExerciseModel')->getWithSession(),
            'sessions' => model('AcademicSessionModel')->where('status',1)->findAll(),
            'levels'   => model('LevelModel')->where('status',1)->orderBy('level_order')->findAll(),
        ]);
    }

    public function saveExercise() {
        $id = $this->request->getPost('id');
        $data = [
            'exercise_name'       => $this->request->getPost('exercise_name'),
            'academic_session_id' => $this->request->getPost('academic_session_id'),
            'start_date'          => $this->request->getPost('start_date'),
            'end_date'            => $this->request->getPost('end_date'),
            'attendance_radius'   => $this->request->getPost('attendance_radius') ?? 100,
            'status'              => 1,
            'updated_at'          => date('Y-m-d H:i:s'),
        ];
        if ($id) {
            model('SiwesExerciseModel')->update($id, $data);
            db_connect()->table('siwes_exercise_levels')->where('siwes_exercise_id', $id)->delete();
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            model('SiwesExerciseModel')->insert($data);
            $id = model('SiwesExerciseModel')->getInsertID();
        }
        $levels = $this->request->getPost('eligible_levels') ?? [];
        if (is_array($levels)) {
            foreach ($levels as $levelId) {
                db_connect()->table('siwes_exercise_levels')->insert(['siwes_exercise_id' => $id, 'level_id' => $levelId]);
            }
        }
        return $this->response->setJSON(responseSuccess('SIWES Exercise saved.'));
    }

    public function toggleExercise(int $id) {
        $m = model('SiwesExerciseModel'); $r = $m->find($id);
        $m->update($id, ['status' => $r['status'] ? 0 : 1]);
        return $this->response->setJSON(responseSuccess('Status updated.'));
    }

    public function getExercise(int $id) {
        $ex = model('SiwesExerciseModel')->find($id);
        $ex['eligible_levels'] = array_column(model('SiwesExerciseModel')->getEligibleLevels($id), 'id');
        return $this->response->setJSON(responseSuccess('OK', $ex));
    }

    public function organizations() {
        return view('admin/organizations/index', [
            'title'         => 'Organizations',
            'organizations' => model('OrganizationModel')->select('organizations.*, departments.name as department_name')->join('departments','departments.id=organizations.department_id','left')->findAll(),
            'departments'   => model('DepartmentModel')->where('status',1)->findAll(),
        ]);
    }

    public function saveOrganization() {
        $id   = $this->request->getPost('id') ?: null;
        $data = $this->request->getPost();
        return $this->response->setJSON(
            (new \App\Services\OrganizationService())->save($data, $id ? (int)$id : null, currentUser()['reference_id'])
        );
    }

    public function placements() {
        return view('admin/placements/index', [
            'title'      => 'Placements',
            'placements' => model('PlacementModel')
                ->select('placements.*, students.surname, students.first_name, students.matric_no, organizations.organization_name, supervisors.full_name as supervisor_name, placements.created_from, placements.source_matric, placements.created_by')
                ->join('students',      'students.id = placements.student_id',           'left')
                ->join('organizations', 'organizations.id = placements.organization_id', 'left')
                ->join('supervisors',   'supervisors.id = placements.supervisor_id',     'left')
                ->orderBy('placements.created_at', 'DESC')
                ->findAll(),
        ]);
    }

    public function approvePlacement(int $id) {
        return $this->response->setJSON((new \App\Services\PlacementService())->approve($id, currentUser()['reference_id']));
    }

    public function rejectPlacement(int $id) {
        return $this->response->setJSON((new \App\Services\PlacementService())->reject($id, currentUser()['reference_id']));
    }

    public function auditLogs() {
        return view('admin/audit_logs', [
            'title' => 'Audit Logs',
            'logs'  => model('AuditLogModel')->orderBy('created_at','DESC')->limit(200)->findAll(),
        ]);
    }

    public function settings() {
        $sm = model('SettingModel');
        return view('admin/settings', [
            'title'    => 'System Settings',
            'settings' => $sm->getAllAsArray(),
            'map_provider' => $sm->get('map_provider') ?? 'osm',
            'map_api_key'  => $sm->get('map_api_key')  ?? '',
            'map_street_view' => $sm->get('map_street_view') ?? '1',
            'map_fullscreen'  => $sm->get('map_fullscreen')  ?? '1',
        ]);
    }

    public function saveSettings() {
        $post = $this->request->getPost();
        $m    = model('SettingModel');
        foreach ($post as $k => $v) {
            if (strpos($k, 'csrf') === false) {
                $m->setValue($k, $v);
            }
        }
        // Handle unchecked checkboxes (not submitted when unchecked)
        foreach (['map_street_view','map_fullscreen'] as $key) {
            if (!isset($post[$key])) $m->setValue($key, '0');
        }
        return $this->response->setJSON(responseSuccess('Settings saved successfully.'));
    }
}