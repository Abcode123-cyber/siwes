<nav id="sidebar">
  <div class="brand">
    <h5><i class="fas fa-graduation-cap me-2"></i>SIWES System</h5>
    <small>Supervisor Panel</small>
  </div>
  <div class="pt-2">
    <a href="/supervisor/dashboard" class="nav-link <?= uri_string()=='supervisor/dashboard'?'active':'' ?>"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
    <div class="nav-heading">Students</div>
    <a href="/supervisor/evaluations" class="nav-link <?= strpos(uri_string(),'supervisor/evaluations')!==false?'active':'' ?>"><i class="fas fa-star"></i>Evaluations</a>
    <a href="/supervisor/activities" class="nav-link <?= strpos(uri_string(),'supervisor/activities')!==false?'active':'' ?>"><i class="fas fa-book-open"></i>Student Activities</a>
    <a href="/supervisor/attendance" class="nav-link <?= strpos(uri_string(),'supervisor/attendance')!==false?'active':'' ?>"><i class="fas fa-calendar-check"></i>Attendance Monitoring</a>
    <a href="/supervisor/students" class="nav-link <?= strpos(uri_string(),'supervisor/students')!==false?'active':'' ?>"><i class="fas fa-users"></i>Assigned Students</a>
    <a href="/auth/logout" class="nav-link mt-2"><i class="fas fa-sign-out-alt"></i>Logout</a>
  </div>
</nav>