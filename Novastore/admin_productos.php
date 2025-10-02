<?php
require 'inc/db.php';
check_login();

$rol = $_SESSION['user_rol'] ?? '';

// Obtener productos
$res = $mysqli->query("SELECT * FROM productos ORDER BY nombre");

// Guardamos los resultados en un array para poder usarlo varias veces
$productos = [];
while ($p = $res->fetch_assoc()) {
    $productos[] = $p;
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Productos - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background: #f5f6fa; }
.card-header { background: #28a745; color: white; }
.table-hover tbody tr:hover { background-color: #e0f7e0; }
.badge-unidad { background-color: #28a745; }
.badge-metros { background-color: #0d6efd; }
.btn-action { transition: transform 0.2s; }
.btn-action:hover { transform: scale(1.1); }
</style>
</head>
<body>
<div class="container mt-5">

<?php if(strtolower($rol) === 'admin'): ?>
    <!-- SECCIÓN ADMIN -->
    <div class="card shadow mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0 d-inline">Panel de Administración</h4>
                <a href="javascript:history.back()" class="btn btn-outline-light btn-sm ms-2"><i class="bi bi-arrow-left"></i> Regresar</a>
            </div>
            <a href="agregar_producto.php" class="btn btn-light btn-sm"><i class="bi bi-plus-circle"></i> Agregar Producto</a>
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
                        <th>Acciones</th>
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
                        <td>
                            <a href="editar_producto.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary btn-action"><i class="bi bi-pencil"></i></a>
                            <a href="eliminar_producto.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('¿Eliminar producto?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-danger">No tienes permiso para ver esta sección.</div>
<?php endif; ?>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

