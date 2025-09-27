<?php
// pages/dashboard.php
require_once __DIR__ . '/../inc/header.php';
require_once __DIR__ . '/../inc/sidebar.php';
?>

<div class="main-content container-fluid">
  <div class="row mb-3">
    <div class="col-12">
      <h1 class="h3">Admin Dashboard</h1>
      <small class="text-muted">Arnold Magalona • 5:36 PM</small>
    </div>
  </div>

  <!-- Top cards -->
  <div class="row">
    <div class="col-md-3">
      <div class="card card-top card-primary">
        <div class="card-body">
          <h5 class="card-title">Primary Card</h5>
          <a class="stretched-link text-white" href="#">View Details</a>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card card-top card-warning">
        <div class="card-body">
          <h5 class="card-title">Warning Card</h5>
          <a class="stretched-link text-dark" href="#">View Details</a>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card card-top card-success">
        <div class="card-body">
          <h5 class="card-title">Success Card</h5>
          <a class="stretched-link text-white" href="#">View Details</a>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card card-top card-danger">
        <div class="card-body">
          <h5 class="card-title">Danger Card</h5>
          <a class="stretched-link text-white" href="#">View Details</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Charts row -->
  <div class="row">
    <div class="col-lg-8">
      <div class="card chart-card">
        <div class="card-header"><i class="fas fa-chart-area"></i> Area Chart Example</div>
        <div class="card-body">
          <canvas id="areaChart" height="120"></canvas>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card chart-card">
        <div class="card-header"><i class="fas fa-chart-bar"></i> Bar Chart Example</div>
        <div class="card-body">
          <canvas id="barChart" height="120"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- DataTable Example -->
  <div class="row">
    <div class="col-12">
      <div class="card mt-3">
        <div class="card-header">DataTable Example</div>
        <div class="card-body">
          <table id="usersTable" class="table table-striped table-bordered">
            <thead>
              <tr><th>Name</th><th>Position</th><th>Office</th><th>Age</th><th>Start date</th><th>Salary</th></tr>
            </thead>
            <tbody>
              <?php
              // static load from DB
              require_once __DIR__ . '/../config.php';
              $res = $mysqli->query("SELECT name, position, office, age, DATE_FORMAT(start_date,'%Y/%m/%d') as sd, salary FROM users");
              if ($res) {
                while ($row = $res->fetch_assoc()) {
                  echo "<tr>
                          <td>{$row['name']}</td>
                          <td>{$row['position']}</td>
                          <td>{$row['office']}</td>
                          <td>{$row['age']}</td>
                          <td>{$row['sd']}</td>
                          <td>{$row['salary']}</td>
                        </tr>";
                }
              } else {
                // fallback static row if DB not present
                echo "<tr><td>Tiger Nixon</td><td>System Architect</td><td>Edinburgh</td><td>61</td><td>2011/04/25</td><td>$320,800</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
