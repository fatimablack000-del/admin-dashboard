<?php
require_once __DIR__ . '/../inc/header.php';
require_once __DIR__ . '/../inc/sidebar.php';
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $stmt = $mysqli->prepare("INSERT INTO users (name, position, office, age, start_date, salary) VALUES (?,?,?,?,?,?)");
  $stmt->bind_param('sssiis', $_POST['name'], $_POST['position'], $_POST['office'], $_POST['age'], $_POST['start_date'], $_POST['salary']);
  $stmt->execute();
  header('Location: user_list.php');
  exit;
}
?>

<div class="main-content container">
  <h2>Add User</h2>
  <form method="post">
    <div class="form-row">
      <div class="form-group col-md-6"><label>Name</label><input name="name" class="form-control" required></div>
      <div class="form-group col-md-6"><label>Position</label><input name="position" class="form-control" required></div>
    </div>
    <div class="form-row">
      <div class="form-group col-md-4"><label>Office</label><input name="office" class="form-control"></div>
      <div class="form-group col-md-2"><label>Age</label><input name="age" type="number" class="form-control"></div>
      <div class="form-group col-md-3"><label>Start date</label><input name="start_date" type="date" class="form-control"></div>
      <div class="form-group col-md-3"><label>Salary</label><input name="salary" class="form-control"></div>
    </div>
    <button class="btn btn-primary">Save</button>
  </form>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
