<?php
// inc/header.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard</title>

  <!-- Bootstrap 4 CSS (Start Bootstrap SB Admin style uses v4) -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />

  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" />

  <!-- Custom CSS -->
  <link rel="stylesheet" href="/admin-dashboard/assets/css/style.css" />
</head>
<body>
  <!-- Top navbar (dark) -->
  <nav class="navbar navbar-expand navbar-dark bg-dark">
    <a class="navbar-brand pl-3" href="#">Start Bootstrap</a>

    <!-- Search (right) -->
    <form class="form-inline ml-auto my-2 my-lg-0">
      <div class="input-group">
        <input class="form-control" type="search" placeholder="Search for..." aria-label="Search" />
        <div class="input-group-append">
          <button class="btn btn-outline-light" type="button"><i class="fas fa-search"></i></button>
        </div>
      </div>
    </form>

    <ul class="navbar-nav ml-2">
      <li class="nav-item dropdown">
        <a class="nav-link" href="#"><i class="fas fa-user-circle fa-lg text-light"></i></a>
      </li>
    </ul>
  </nav>

<div class="d-flex">
