<nav id="sidebar">
  <div class="brand">
    <h5><i class="fas fa-graduation-cap me-2"></i>SIWES System</h5>
    <small>Student Portal</small>
  </div>
  <div class="pt-2">
    <a href="/student/dashboard" class="nav-link <?= uri_string()=='student/dashboard'?'active':'' ?>"><i class="fas fa-home"></i>Dashboard</a>
    <div class="nav-heading">My SIWES</div>
    <a href="/student/activities" class="nav-link <?= strpos(uri_string(),'student/activities')!==false&&strpos(uri_string(),'feedback')===false?'active':'' ?>"><i class="fas fa-book-open"></i>My Logbook</a>
    <a href="/student/performance" class="nav-link <?= strpos(uri_string(),'student/performance')!==false?'active':'' ?>"><i class="fas fa-chart-line"></i>My Performance</a>
    <a href="/student/activities/feedback" class="nav-link <?= strpos(uri_string(),'activities/feedback')!==false?'active':'' ?>"><i class="fas fa-comments"></i>Supervisor Feedback</a>
    <a href="/student/attendance" class="nav-link <?= strpos(uri_string(),'student/attendance')!==false&&strpos(uri_string(),'history')===false?'active':'' ?>"><i class="fas fa-calendar-check"></i>Mark Attendance</a>
    <a href="/student/attendance/history" class="nav-link <?= strpos(uri_string(),'attendance/history')!==false?'active':'' ?>"><i class="fas fa-history"></i>Attendance History</a>
    <a href="/student/org-request" class="nav-link <?= strpos(uri_string(),'org-request')!==false?'active':'' ?>"><i class="fas fa-paper-plane"></i>Organization Request</a>
    <a href="/student/placement" class="nav-link <?= strpos(uri_string(),'student/placement')!==false?'active':'' ?>"><i class="fas fa-map-marker-alt"></i>My Placement</a>
    <a href="/student/profile" class="nav-link <?= strpos(uri_string(),'student/profile')!==false?'active':'' ?>"><i class="fas fa-user"></i>My Profile</a>
    <a href="/auth/logout" class="nav-link mt-2"><i class="fas fa-sign-out-alt"></i>Logout</a>
  </div>
</nav>