<?php
// inc/sidebar.php
?>
<!-- Left sidebar -->
<nav id="sidebar" class="bg-dark text-white" style="min-width:220px; max-width:220px; height:100vh;">
  <div class="sidebar-header text-center py-4">
    <p class="mb-0">CORE</p>
    <h5 class="font-weight-light">Dashboard</h5>
  </div>
  <ul class="list-unstyled components">
    <li class="active"><a href="/admin-dashboard/pages/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
    <li><a href="/admin-dashboard/pages/add_user.php"><i class="fas fa-user-plus"></i> Add User</a></li>
    <li><a href="/admin-dashboard/pages/user_list.php"><i class="fas fa-users"></i> User List</a></li>
  </ul>

  <div class="sidebar-footer text-center" style="position:absolute; bottom:0; width:100%; padding:10px; font-size:0.9rem;">
    Logged in as: <br><strong>Start Bootstrap</strong>
  </div>
</nav>
