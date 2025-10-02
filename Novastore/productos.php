<?php
require 'inc/db.php';
check_login();

$rol = $_SESSION['user_rol'] ?? '';
$return_page = $_GET['return'] ?? 'dashboard.php';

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
<title>Productos - NovaStore</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <a href="<?= htmlspecialchars($return_page) ?>" class="btn btn-outline-secondary mb-3">&larr; Volver</a>

    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Productos</h4>
            <?php if(strtolower($rol) === 'admin'): ?>
            <a href="agregar_producto.php?return=<?= urlencode($return_page) ?>" class="btn btn-light btn-sm">
                <i class="bi bi-plus-circle"></i> Agregar Producto
            </a>
            <?php endif; ?>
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
                        <?php if(strtolower($rol) === 'admin'): ?><th>Acciones</th><?php endif; ?>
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
                            <?= $p['tipo_medida']=='unidad' ? $p['stock'].' unidades' : $p['metros'].' mts' ?>
                        </td>
                        <?php if(strtolower($rol) === 'admin'): ?>
                        <td>
                            <a href="editar_producto.php?id=<?= $p['id'] ?>&return=<?= urlencode($return_page) ?>" class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="eliminar_producto.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar producto?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                        <?php endif; ?>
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



