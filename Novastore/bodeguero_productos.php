<?php
require 'inc/db.php';
check_login();

$rol = $_SESSION['user_rol'] ?? '';

// Solo Bodeguero
if(strtolower($rol) !== 'bodeguero') {
    die('Acceso denegado. Solo Bodeguero.');
}

// Obtener productos
$res = $mysqli->query("SELECT * FROM productos ORDER BY nombre");
$productos = [];
while ($p = $res->fetch_assoc()) {
    $productos[] = $p;
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Productos - Bodeguero</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background: #f5f6fa; }
.card-header { background: #0d6efd; color: white; }
.table-hover tbody tr:hover { background-color: #e0f7e0; }
.badge-unidad { background-color: #28a745; }
.badge-metros { background-color: #0d6efd; }
</style>
</head>
<body>
<div class="container mt-5">

<div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Panel de Bodeguero</h4>
        <a href="javascript:history.back()" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left"></i> Regresar</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Tipo Medida</th>
                    <th>Cantidad</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($productos as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['codigo']) ?></td>
                    <td><?= htmlspecialchars($p['nombre']) ?></td>
                    <td><?= htmlspecialchars($p['tipo_medida']) ?></td>
                    <td>
                        <?php if($p['tipo_medida'] === 'unidad'): ?>
                            <span class="badge badge-unidad"><?= $p['stock'] ?> unidades</span>
                        <?php else: ?>
                            <span class="badge badge-metros"><?= $p['metros'] ?> mts</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

