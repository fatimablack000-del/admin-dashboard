<?php
require_once __DIR__ . '/../inc/header.php';
require_once __DIR__ . '/../inc/sidebar.php';
require_once __DIR__ . '/../config.php';
?>

<div class="main-content container">
  <h2>User List</h2>
  <table class="table table-bordered">
    <thead><tr><th>Name</th><th>Position</th><th>Office</th><th>Age</th><th>Start date</th><th>Salary</th></tr></thead>
    <tbody>
      <?php
      $res = $mysqli->query("SELECT name,position,office,age,DATE_FORMAT(start_date,'%Y/%m/%d') as sd,salary FROM users");
      while ($r = $res->fetch_assoc()) {
        echo "<tr><td>{$r['name']}</td><td>{$r['position']}</td><td>{$r['office']}</td><td>{$r['age']}</td><td>{$r['sd']}</td><td>{$r['salary']}</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
