<?php
require 'inc/db.php';
check_login();

if (isset($_POST['registrar'])) {
    $producto_id = (int)($_POST['producto_id'] ?? 0);
    $tipo = $_POST['tipo'] ?? 'entrada';
    $cantidad = (int)($_POST['cantidad'] ?? 0);
    $observ = $_POST['observaciones'] ?? '';
    $usuario_id = $_SESSION['user_id'];

    if ($producto_id <= 0 || $cantidad <= 0) {
        $error = "Producto y cantidad válidos son requeridos.";
    } else {
        $stmt = $mysqli->prepare("INSERT INTO movimientos (producto_id, tipo, cantidad, usuario_id, observaciones) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('isiss', $producto_id, $tipo, $cantidad, $usuario_id, $observ);
        $stmt->execute();

        if ($tipo === 'entrada') {
            $stmt2 = $mysqli->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");
            $stmt2->bind_param('ii', $cantidad, $producto_id);
        } else {
            $stmt2 = $mysqli->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
            $stmt2->bind_param('ii', $cantidad, $producto_id);
        }
        $stmt2->execute();
        header('Location: movimientos.php');
        exit;
    }
}

$productos = $mysqli->query("SELECT id, nombre, stock FROM productos ORDER BY nombre");

$movs = $mysqli->query("SELECT m.*, p.nombre as producto, u.usuario as usuario 
                        FROM movimientos m 
                        LEFT JOIN productos p ON p.id=m.producto_id 
                        LEFT JOIN usuarios u ON u.id=m.usuario_id 
                        ORDER BY m.fecha DESC LIMIT 100");
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Movimientos - NovaStore</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .card {
      border-radius: 1rem;
    }
    .btn-primary {
      background: linear-gradient(90deg, #ff512f, #dd2476);
      border: none;
    }
    .btn-primary:hover {
      background: linear-gradient(90deg, #dd2476, #ff512f);
    }
    .badge-entrada { background-color: #28a745; }
    .badge-salida { background-color: #dc3545; }
  </style>
</head>
<body class="bg-light">
<div class="container mt-4">
  <a href="dashboard.php" class="btn btn-outline-primary mb-3">⬅ Volver</a>
  <div class="card shadow mb-4">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">Registrar Movimiento</h4>
    </div>
    <div class="card-body">
      <?php if (!empty($error)) echo '<div class="alert alert-danger">'.htmlspecialchars($error).'</div>'; ?>
      <form method="post">
        <div class="row g-2 mb-3">
          <div class="col-md-5">
            <select name="producto_id" class="form-select" required>
              <?php while($p = $productos->fetch_assoc()): ?>
                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?> (Stock: <?= $p['stock'] ?>)</option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="col-md-2">
            <select name="tipo" class="form-select">
              <option value="entrada">Entrada</option>
              <option value="salida">Salida</option>
            </select>
          </div>
          <div class="col-md-2">
            <input name="cantidad" type="number" class="form-control" value="1" min="1">
          </div>
          <div class="col-md-3">
            <button name="registrar" class="btn btn-primary w-100">Registrar</button>
          </div>
        </div>
        <div class="mb-2">
          <textarea name="observaciones" class="form-control" placeholder="Observaciones (opcional)"></textarea>
        </div>
      </form>
    </div>
  </div>

  <div class="card shadow">
    <div class="card-header bg-dark text-white">
      <h4 class="mb-0">Últimos movimientos</h4>
    </div>
    <div class="card-body">
      <table class="table table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>Fecha</th>
            <th>Producto</th>
            <th>Tipo</th>
            <th>Cantidad</th>
            <th>Usuario</th>
            <th>Observaciones</th>
          </tr>
        </thead>
        <tbody>
        <?php while($m = $movs->fetch_assoc()): ?>
          <tr>
            <td><?= $m['fecha'] ?></td>
            <td><?= htmlspecialchars($m['producto']) ?></td>
            <td>
              <span class="badge <?= $m['tipo'] === 'entrada' ? 'badge-entrada' : 'badge-salida' ?>">
                <?= ucfirst($m['tipo']) ?>
              </span>
            </td>
            <td><strong><?= $m['cantidad'] ?></strong></td>
            <td><?= htmlspecialchars($m['usuario'] ?? '---') ?></td>
            <td><?= htmlspecialchars($m['observaciones']) ?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>


