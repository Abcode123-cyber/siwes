<nav id="sidebar">
  <div class="brand">
    <h5><i class="fas fa-graduation-cap me-2"></i>SIWES System</h5>
    <small>Coordinator Panel</small>
  </div>
  <div class="pt-2">
    <a href="/coordinator/dashboard" class="nav-link <?= uri_string()=='coordinator/dashboard'?'active':'' ?>"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
    <div class="nav-heading">Department</div>
    <a href="/coordinator/students" class="nav-link <?= strpos(uri_string(),'coordinator/students')!==false?'active':'' ?>"><i class="fas fa-user-graduate"></i>Students</a>
    <a href="/coordinator/organizations" class="nav-link <?= strpos(uri_string(),'coordinator/organizations')===0||uri_string()==='coordinator/organizations'?'active':'' ?>"><i class="fas fa-building"></i>Organizations</a>
    <a href="/coordinator/organizations/requests" class="nav-link <?= strpos(uri_string(),'organizations/requests')!==false?'active':'' ?>"><i class="fas fa-inbox"></i>Organization Requests</a>
    <a href="/coordinator/placements" class="nav-link <?= strpos(uri_string(),'coordinator/placements')!==false?'active':'' ?>"><i class="fas fa-map-marker-alt"></i>Placements</a>
    <a href="/coordinator/activities" class="nav-link <?= strpos(uri_string(),'coordinator/activities')!==false?'active':'' ?>"><i class="fas fa-book-open"></i>Activity Monitoring</a>
    <a href="/coordinator/attendance" class="nav-link <?= strpos(uri_string(),'coordinator/attendance')!==false?'active':'' ?>"><i class="fas fa-calendar-check"></i>Attendance Monitoring</a>
    <a href="/coordinator/reports" class="nav-link <?= strpos(uri_string(),'coordinator/reports')!==false?'active':'' ?>"><i class="fas fa-chart-bar"></i>Department Reports</a>
    <a href="/auth/logout" class="nav-link mt-2"><i class="fas fa-sign-out-alt"></i>Logout</a>
  </div>
</nav>