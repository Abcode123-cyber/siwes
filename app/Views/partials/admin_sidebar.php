<nav id="sidebar">
  <div class="brand">
    <h5><i class="fas fa-graduation-cap me-2"></i>SIWES System</h5>
    <small>Administration Panel</small>
  </div>
  <div class="pt-2">
    <a href="/admin/dashboard" class="nav-link <?= (uri_string()=='admin/dashboard')?'active':'' ?>"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
    <div class="nav-heading">Academic Structure</div>
    <a href="/admin/academic/faculties" class="nav-link <?= strpos(uri_string(),'academic/faculties')!==false?'active':'' ?>"><i class="fas fa-university"></i>Faculties</a>
    <a href="/admin/academic/departments" class="nav-link <?= strpos(uri_string(),'academic/departments')!==false?'active':'' ?>"><i class="fas fa-building"></i>Departments</a>
    <a href="/admin/academic/programmes" class="nav-link <?= strpos(uri_string(),'academic/programmes')!==false?'active':'' ?>"><i class="fas fa-book"></i>Programmes</a>
    <a href="/admin/academic/levels" class="nav-link <?= strpos(uri_string(),'academic/levels')!==false?'active':'' ?>"><i class="fas fa-layer-group"></i>Levels</a>
    <a href="/admin/academic/study-modes" class="nav-link <?= strpos(uri_string(),'study-modes')!==false?'active':'' ?>"><i class="fas fa-clock"></i>Study Modes</a>
    <a href="/admin/academic/sessions" class="nav-link <?= strpos(uri_string(),'academic/sessions')!==false?'active':'' ?>"><i class="fas fa-calendar"></i>Academic Sessions</a>
    <div class="nav-heading">Users</div>
    <a href="/admin/users/students" class="nav-link <?= strpos(uri_string(),'users/students')!==false?'active':'' ?>"><i class="fas fa-user-graduate"></i>Students</a>
    <a href="/admin/users/coordinators" class="nav-link <?= strpos(uri_string(),'users/coordinators')!==false?'active':'' ?>"><i class="fas fa-user-tie"></i>Coordinators</a>
    <a href="/admin/users/supervisors" class="nav-link <?= strpos(uri_string(),'users/supervisors')!==false?'active':'' ?>"><i class="fas fa-user-check"></i>Supervisors</a>
    <a href="/admin/users/administrators" class="nav-link <?= strpos(uri_string(),'users/administrators')!==false?'active':'' ?>"><i class="fas fa-user-shield"></i>Administrators</a>
    <div class="nav-heading">SIWES Management</div>
    <a href="/admin/siwes/exercises" class="nav-link <?= strpos(uri_string(),'siwes/exercises')!==false?'active':'' ?>"><i class="fas fa-cogs"></i>SIWES Exercises</a>
    <a href="/admin/siwes/organizations" class="nav-link <?= strpos(uri_string(),'siwes/organizations')!==false?'active':'' ?>"><i class="fas fa-building"></i>Organizations</a>
    <a href="/admin/siwes/placements" class="nav-link <?= strpos(uri_string(),'siwes/placements')!==false?'active':'' ?>"><i class="fas fa-map-marker-alt"></i>Placements</a>
    <a href="/admin/supervisor-allocation" class="nav-link <?= strpos(uri_string(),'supervisor-allocation')!==false?'active':'' ?>"><i class="fas fa-user-tag"></i>Supervisor Allocation</a>
    <a href="/admin/activities" class="nav-link <?= strpos(uri_string(),'admin/activities')!==false?'active':'' ?>"><i class="fas fa-book-open"></i>Activities</a>
    <a href="/admin/attendance" class="nav-link <?= strpos(uri_string(),'admin/attendance')!==false?'active':'' ?>"><i class="fas fa-calendar-check"></i>Attendance Monitoring</a>
    <div class="nav-heading">System</div>
    <a href="/admin/analytics" class="nav-link <?= strpos(uri_string(),'admin/analytics')!==false?'active':'' ?>"><i class="fas fa-chart-line"></i>Analytics</a>
    <a href="/admin/evaluations" class="nav-link <?= strpos(uri_string(),'admin/evaluations')!==false?'active':'' ?>"><i class="fas fa-star"></i>Evaluations</a>
    <a href="/admin/reports/attendance" class="nav-link <?= strpos(uri_string(),'admin/reports')!==false?'active':'' ?>"><i class="fas fa-file-alt"></i>Reports</a>
    <a href="/admin/audit-logs" class="nav-link <?= strpos(uri_string(),'audit-logs')!==false?'active':'' ?>"><i class="fas fa-history"></i>Audit Logs</a>
    <a href="/admin/settings" class="nav-link <?= strpos(uri_string(),'settings')!==false?'active':'' ?>"><i class="fas fa-wrench"></i>Settings</a>
    <a href="/auth/logout" class="nav-link mt-2"><i class="fas fa-sign-out-alt"></i>Logout</a>
  </div>
</nav>