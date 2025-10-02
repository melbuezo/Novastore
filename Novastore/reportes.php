<?php
require 'inc/db.php';
check_login();

$res = $mysqli->query("SELECT * FROM productos ORDER BY stock ASC");
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reportes - NovaStore</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #ffecd2, #fcb69f);
      min-height: 100vh;
    }
    h2 {
      color: #d63384;
      margin-top: 20px;
      text-align: center;
      font-weight: bold;
      text-shadow: 1px 1px 2px #fff;
    }
    a.btn-back {
      margin: 20px;
    }
    table {
      margin: 0 auto;
      width: 90%;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }
    thead {
      background-color: #d63384;
      color: white;
    }
    tbody tr:nth-child(odd) {
      background-color: #ffe5ec;
    }
    tbody tr:nth-child(even) {
      background-color: #ffd6e7;
    }
  </style>
</head>
<body>
  <a href="dashboard.php" class="btn btn-primary btn-back">← Volver al Dashboard</a>
  <h2>Reporte de Stock</h2>
  <div class="table-responsive">
    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>ID</th>
          <th>Código</th>
          <th>Nombre</th>
          <th>Stock</th>
          <th>Unidad</th>
        </tr>
      </thead>
      <tbody>
        <?php while($r = $res->fetch_assoc()): ?>
          <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['codigo']) ?></td>
            <td><?= htmlspecialchars($r['nombre']) ?></td>
            <td><?= $r['stock'] ?></td>
            <td><?= htmlspecialchars($r['unidad']) ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

