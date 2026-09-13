<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Auth\AuthController::login');
$routes->get('auth/login', 'Auth\AuthController::login');
$routes->post('auth/login', 'Auth\AuthController::doLogin');
$routes->get('auth/logout', 'Auth\AuthController::logout');
$routes->get('auth/change-password', 'Auth\AuthController::changePassword', ['filter' => 'auth']);
$routes->post('auth/change-password', 'Auth\AuthController::doChangePassword', ['filter' => 'auth']);

// ADMIN ROUTES
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
    // Academic Structure

    // $routes->get('supervisor-allocation',                      'Admin\SupervisorAllocationController::index');
    // $routes->post('supervisor-allocation/assign-single',       'Admin\SupervisorAllocationController::assignSingle');
    // $routes->post('supervisor-allocation/assign-bulk',         'Admin\SupervisorAllocationController::assignBulk');
    // $routes->post('supervisor-allocation/remove-supervisor',   'Admin\SupervisorAllocationController::removeSupervisor');
    // $routes->post('supervisor-allocation/auto-preview',        'Admin\SupervisorAllocationController::autoPreview');
    // $routes->post('supervisor-allocation/auto-apply',          'Admin\SupervisorAllocationController::autoApply');
    // $routes->post('supervisor-allocation/upload',              'Admin\SupervisorAllocationController::uploadAllocation');
    // $routes->get('supervisor-allocation/download-template',    'Admin\SupervisorAllocationController::downloadTemplate');

    $routes->get('supervisor-allocation',                       'Admin\SupervisorAllocationController::index');
    $routes->post('supervisor-allocation/load-table',           'Admin\SupervisorAllocationController::loadTableData');
    $routes->get('supervisor-allocation/student-details/(:num)','Admin\SupervisorAllocationController::getStudentDetails/$1');
    $routes->post('supervisor-allocation/assign-single',        'Admin\SupervisorAllocationController::assignSingle');
    $routes->post('supervisor-allocation/assign-bulk',          'Admin\SupervisorAllocationController::assignBulk');
    $routes->post('supervisor-allocation/remove-supervisor',    'Admin\SupervisorAllocationController::removeSupervisor');
    $routes->post('supervisor-allocation/auto-preview',         'Admin\SupervisorAllocationController::autoPreview');
    $routes->post('supervisor-allocation/auto-apply',           'Admin\SupervisorAllocationController::autoApply');
    $routes->post('supervisor-allocation/upload',               'Admin\SupervisorAllocationController::uploadAllocation');
    $routes->get('supervisor-allocation/download-template',     'Admin\SupervisorAllocationController::downloadTemplate');


    $routes->get('academic/departments/by-faculty/(:num)', 'Admin\AcademicController::departmentsByFaculty/$1');
    $routes->get('academic/programmes/by-department/(:num)', 'Admin\AcademicController::programmesByDepartment/$1');

    $routes->get('academic/faculties', 'Admin\AcademicController::faculties');
    $routes->post('academic/faculties/save', 'Admin\AcademicController::saveFaculty');
    $routes->post('academic/faculties/toggle/(:num)', 'Admin\AcademicController::toggleFaculty/$1');
    $routes->get('academic/departments', 'Admin\AcademicController::departments');
    $routes->post('academic/departments/save', 'Admin\AcademicController::saveDepartment');
    $routes->post('academic/departments/toggle/(:num)', 'Admin\AcademicController::toggleDepartment/$1');
    $routes->get('academic/programmes', 'Admin\AcademicController::programmes');
    $routes->post('academic/programmes/save', 'Admin\AcademicController::saveProgramme');
    $routes->post('academic/programmes/toggle/(:num)', 'Admin\AcademicController::toggleProgramme/$1');
    $routes->get('academic/levels', 'Admin\AcademicController::levels');
    $routes->post('academic/levels/save', 'Admin\AcademicController::saveLevel');
    $routes->post('academic/levels/toggle/(:num)', 'Admin\AcademicController::toggleLevel/$1');
    $routes->get('academic/study-modes', 'Admin\AcademicController::studyModes');
    $routes->post('academic/study-modes/save', 'Admin\AcademicController::saveStudyMode');
    $routes->post('academic/study-modes/toggle/(:num)', 'Admin\AcademicController::toggleStudyMode/$1');
    $routes->get('academic/sessions', 'Admin\AcademicController::sessions');
    $routes->post('academic/sessions/save', 'Admin\AcademicController::saveSession');
    $routes->post('academic/sessions/set-current/(:num)', 'Admin\AcademicController::setCurrentSession/$1');
    // Users
    $routes->get('users/administrators', 'Admin\UserController::administrators');
    $routes->post('users/administrators/save', 'Admin\UserController::saveAdministrator');
    $routes->post('users/administrators/toggle/(:num)', 'Admin\UserController::toggleAdmin/$1');
    $routes->get('users/coordinators', 'Admin\UserController::coordinators');
    $routes->post('users/coordinators/save', 'Admin\UserController::saveCoordinator');
    $routes->post('users/coordinators/toggle/(:num)', 'Admin\UserController::toggleCoordinator/$1');
    $routes->get('users/supervisors', 'Admin\UserController::supervisors');
    $routes->post('users/supervisors/save', 'Admin\UserController::saveSupervisor');
    $routes->post('users/supervisors/toggle/(:num)', 'Admin\UserController::toggleSupervisor/$1');
    $routes->get('users/students', 'Admin\UserController::students');
    $routes->post('users/students/save', 'Admin\UserController::saveStudent');
    $routes->get('users/students/view/(:num)', 'Admin\UserController::viewStudent/$1');
    $routes->post('users/students/toggle/(:num)', 'Admin\UserController::toggleStudent/$1');
    $routes->post('users/students/import', 'Admin\UserController::importStudents');
    $routes->get('users/students/download-template', 'Admin\UserController::downloadImportTemplate');
    $routes->get('users/students/download-reference', 'Admin\UserController::downloadReferenceData');
    $routes->post('users/supervisors/import',           'Admin\UserController::importSupervisors');
    $routes->get('users/supervisors/download-template', 'Admin\UserController::downloadSupervisorTemplate');
    $routes->delete('users/students/delete/(:num)', 'Admin\UserController::deleteStudent/$1');
    // SIWES
    $routes->get('siwes/exercises', 'Admin\SiwesController::exercises');
    $routes->post('siwes/exercises/save', 'Admin\SiwesController::saveExercise');
    $routes->post('siwes/exercises/toggle/(:num)', 'Admin\SiwesController::toggleExercise/$1');
    $routes->get('siwes/exercises/get/(:num)', 'Admin\SiwesController::getExercise/$1');
    $routes->get('siwes/organizations', 'Admin\SiwesController::organizations');
    $routes->post('siwes/organizations/save', 'Admin\SiwesController::saveOrganization');
    $routes->get('siwes/placements', 'Admin\SiwesController::placements');
    $routes->post('siwes/placements/approve/(:num)', 'Admin\SiwesController::approvePlacement/$1');
    $routes->post('siwes/placements/reject/(:num)', 'Admin\SiwesController::rejectPlacement/$1');
    $routes->get('audit-logs', 'Admin\SiwesController::auditLogs');
    $routes->get('settings', 'Admin\SiwesController::settings');
    $routes->post('settings/save', 'Admin\SiwesController::saveSettings');
});

// COORDINATOR ROUTES
$routes->group('coordinator', ['filter' => 'auth:coordinator'], function($routes) {
    $routes->get('dashboard', 'Coordinator\DashboardController::index');
    $routes->get('students', 'Coordinator\StudentsController::index');
    $routes->get('organizations/requests/view/(:num)', 'Coordinator\OrganizationsController::getRequest/$1');
    $routes->get('students/view/(:num)', 'Coordinator\StudentsController::view/$1');
    $routes->post('students/save', 'Coordinator\StudentsController::saveStudent');
    $routes->post('students/import', 'Coordinator\StudentsController::importStudents');
    $routes->get('organizations', 'Coordinator\OrganizationsController::index');
    $routes->post('organizations/save', 'Coordinator\OrganizationsController::saveOrganization');
    $routes->get('organizations/requests', 'Coordinator\OrganizationsController::requests');
    $routes->post('organizations/requests/approve/(:num)', 'Coordinator\OrganizationsController::approveRequest/$1');
    $routes->post('organizations/requests/reject/(:num)', 'Coordinator\OrganizationsController::rejectRequest/$1');
    $routes->get('placements', 'Coordinator\PlacementsController::index');
    $routes->post('placements/create', 'Coordinator\PlacementsController::createPlacement');
    $routes->post('placements/approve/(:num)', 'Coordinator\PlacementsController::approvePlacement/$1');
    $routes->post('placements/reject/(:num)', 'Coordinator\PlacementsController::rejectPlacement/$1');
    $routes->post('placements/assign-supervisor/(:num)', 'Coordinator\PlacementsController::assignSupervisor/$1');
});

// SUPERVISOR ROUTES
$routes->group('supervisor', ['filter' => 'auth:supervisor'], function($routes) {
    $routes->get('dashboard', 'Supervisor\DashboardController::index');
    $routes->get('students', 'Supervisor\DashboardController::assignedStudents');
});

// STUDENT ROUTES
$routes->group('student', ['filter' => 'auth:student'], function($routes) {
    $routes->get('dashboard', 'Student\DashboardController::index');
    $routes->get('org-request', 'Student\DashboardController::orgRequests');
    $routes->post('org-request/submit', 'Student\DashboardController::submitOrgRequest');
    $routes->get('placement', 'Student\DashboardController::placementInfo');
    $routes->get('profile', 'Student\DashboardController::profile');
    $routes->post('notifications/read/(:num)', 'Student\DashboardController::markRead/$1');
});

// ── PHASE 2: ATTENDANCE ROUTES ──────────────────────────────────────────

// Student attendance
$routes->group('student', ['filter' => 'auth:student'], function($routes) {
    $routes->get('attendance',                      'Student\AttendanceController::index');
    $routes->post('attendance/check-eligibility',   'Student\AttendanceController::checkEligibility');
    $routes->post('attendance/submit',              'Student\AttendanceController::submit');
    $routes->get('attendance/history',              'Student\AttendanceController::history');
});

// Student org requests
$routes->group('student', ['filter' => 'auth:student'], function($routes) {
    $routes->get('org-requests',         'Student\DashboardController::orgRequests');
    $routes->post('org-requests/submit', 'Student\DashboardController::submitOrgRequest');
    $routes->get('placement',            'Student\DashboardController::placementInfo');
    $routes->get('profile',              'Student\DashboardController::profile');
    $routes->post('notifications/(:num)/read', 'Student\DashboardController::markRead/$1');
});

// Supervisor attendance monitoring
$routes->group('supervisor', ['filter' => 'auth:supervisor'], function($routes) {
    $routes->get('attendance',                   'Supervisor\AttendanceController::index');
    $routes->get('attendance/photo/(:segment)',  'Supervisor\AttendanceController::photo/$1');
});


// Coordinator attendance monitoring
$routes->group('coordinator', ['filter' => 'auth:coordinator'], function($routes) {
    $routes->get('attendance', 'Coordinator\AttendanceController::index');
});

// Admin attendance monitoring
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('attendance', 'Admin\AttendanceController::index');
});

// ── PHASE 3: ACTIVITY ROUTES ─────────────────────────────────────────────

// Student
$routes->group('student', ['filter' => 'auth:student'], function($routes) {
    $routes->get('activities',                        'Student\ActivityController::index');
    $routes->post('activities/save',                  'Student\ActivityController::save');
    $routes->get('activities/view/(:num)',             'Student\ActivityController::view/$1');
    $routes->post('activities/submit/(:num)',          'Student\ActivityController::submitDraft/$1');
    $routes->post('activities/upload/(:num)',          'Student\ActivityController::uploadFiles/$1');
    $routes->get('activities/file/(:segment)',         'Student\ActivityController::file/$1');
    $routes->get('activities/feedback',               'Student\ActivityController::feedback');
});

// Supervisor
$routes->group('supervisor', ['filter' => 'auth:supervisor'], function($routes) {
    $routes->get('activities',                        'Supervisor\ActivityController::index');
    $routes->get('activities/view/(:num)',             'Supervisor\ActivityController::view/$1');
    $routes->post('activities/review/(:num)',          'Supervisor\ActivityController::review/$1');
    $routes->post('activities/feedback/(:num)',        'Supervisor\ActivityController::feedback/$1');
    $routes->get('activities/file/(:segment)',         'Supervisor\ActivityController::file/$1');
});

// Coordinator
$routes->group('coordinator', ['filter' => 'auth:coordinator'], function($routes) {
    $routes->get('activities', 'Coordinator\ActivityController::index');
});

// Admin
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('activities',                        'Admin\ActivityController::index');
    $routes->get('activities/categories',             'Admin\ActivityController::categories');
    $routes->post('activities/categories/save',       'Admin\ActivityController::saveCategory');
    $routes->post('activities/categories/toggle/(:num)', 'Admin\ActivityController::toggleCategory/$1');
});

// ── PHASE 4: EVALUATION, REPORTS, ANALYTICS ──────────────────────────────

// Supervisor — evaluations
$routes->group('supervisor', ['filter' => 'auth:supervisor'], function($routes) {
    $routes->get('evaluations',                 'Supervisor\EvaluationController::index');
    $routes->get('evaluations/form/(:num)',     'Supervisor\EvaluationController::form/$1');
    $routes->post('evaluations/save',           'Supervisor\EvaluationController::save');
});

// Student — performance
$routes->group('student', ['filter' => 'auth:student'], function($routes) {
    $routes->get('performance', 'Student\PerformanceController::index');
});

// Coordinator — reports
$routes->group('coordinator', ['filter' => 'auth:coordinator'], function($routes) {
    $routes->get('reports', 'Coordinator\ReportController::index');
});

// Admin — evaluations, reports, analytics
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('evaluations',                    'Admin\EvaluationController::index');
    $routes->post('evaluations/complete/(:num)',   'Admin\EvaluationController::complete/$1');
    $routes->get('reports/attendance',             'Admin\ReportController::attendance');
    $routes->get('reports/activities',             'Admin\ReportController::activities');
    $routes->get('reports/completion',             'Admin\ReportController::completion');
    $routes->get('analytics',                      'Admin\ReportController::analytics');
    $routes->get('reports/print/(:alpha)',         'Admin\ReportController::print/$1');
});

// ── LOCATION PICKER (public — no auth) ───────────────────────────────
$routes->get('locate/(:segment)',   'LocationController::pickup/$1');
$routes->post('locate/submit',      'LocationController::submit');

// ── LOCATION TOKEN (auth required) ───────────────────────────────────
$routes->post('location/generate',          'LocationController::generate', ['filter'=>'auth']);
$routes->get('location/status/(:segment)',  'LocationController::status/$1', ['filter'=>'auth']);
