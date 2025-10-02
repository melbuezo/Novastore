<?php
require 'inc/db.php';
check_login();
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Dashboard - NovaStore</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
  background: #f0f2f5;
  font-family: 'Segoe UI', sans-serif;
}
.navbar {
  background: linear-gradient(90deg, #ff512f, #dd2476);
}
.card {
  border: none;
  border-radius: 1rem;
  transition: transform 0.3s, box-shadow 0.3s;
  cursor: pointer;
}
.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
.card-icon { font-size: 3rem; margin-bottom: 10px; }
.card-productos { background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; }
.card-movimientos { background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; }
.card-reportes { background: linear-gradient(135deg, #fa709a, #fee140); color: white; }
.card-text { opacity: 0.85; }

/* Logo Header */
.logo-header {
  background: linear-gradient(135deg, #ff512f, #dd2476);
  color: white;
  border-radius: 1rem;
  padding: 40px 20px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.2);
  text-align: center;
  margin: 30px 0;
}
.logo-header img {
  max-width: 120px;
  margin-bottom: 15px;
}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container-fluid">
  <a class="navbar-brand fw-bold" href="#">NovaStore</a>
  <div class="d-flex">
    <span class="navbar-text me-3 text-white">👋 Hola, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
    <a class="btn btn-light btn-sm fw-bold" href="logout.php">Salir</a>
  </div>
</div>
</nav>

<!-- LOGO HEADER CON PNG -->
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="logo-header">
        <img src="Telerax.jpeg" alt="NovaStore Logo">
        <h1 class="fw-bold">NovaStore</h1>
        <p class="lead">Sistema de Gestión de Inventario</p>
      </div>
    </div>
  </div>
</div>

<div class="container mt-5">
  <div class="row text-center g-4">

    <!-- Productos -->
    <div class="col-md-4">
      <a href="productos.php?return=dashboard.php" class="text-decoration-none">
        <div class="card card-productos shadow">
          <div class="card-body">
            <div class="card-icon"><i class="bi bi-box-seam"></i></div>
            <h5 class="fw-bold">Productos</h5>
            <p class="card-text">Gestionar inventario</p>
          </div>
        </div>
      </a>
    </div>

    <!-- Movimientos -->
    <div class="col-md-4">
      <a href="movimientos.php?return=dashboard.php" class="text-decoration-none">
        <div class="card card-movimientos shadow">
          <div class="card-body">
            <div class="card-icon"><i class="bi bi-arrow-left-right-circle"></i></div>
            <h5 class="fw-bold">Movimientos</h5>
            <p class="card-text">Entradas y salidas</p>
          </div>
        </div>
      </a>
    </div>

    <!-- Reportes -->
    <div class="col-md-4">
      <a href="reportes.php?return=dashboard.php" class="text-decoration-none">
        <div class="card card-reportes shadow">
          <div class="card-body">
            <div class="card-icon"><i class="bi bi-bar-chart-line"></i></div>
            <h5 class="fw-bold">Reportes</h5>
            <p class="card-text">Stock actual</p>
          </div>
        </div>
      </a>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



