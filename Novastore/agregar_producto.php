<?php
require 'inc/db.php';
check_login();

// Solo Admin
if (strtolower($_SESSION['user_rol'] ?? '') !== 'admin') {
    die('Acceso denegado. Solo Admin.');
}

$mensaje = '';

if(isset($_POST['guardar'])) {
    $codigo = $mysqli->real_escape_string($_POST['codigo']);
    $nombre = $mysqli->real_escape_string($_POST['nombre']);
    $tipo_medida = $_POST['tipo_medida'];
    $stock = intval($_POST['stock']);
    $metros = floatval($_POST['metros']);

    $sql = "INSERT INTO productos (codigo, nombre, tipo_medida, stock, metros) 
            VALUES ('$codigo', '$nombre', '$tipo_medida', $stock, $metros)";
    if($mysqli->query($sql)) {
        $mensaje = 'Producto agregado correctamente';
    } else {
        $mensaje = 'Error: ' . $mysqli->error;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Agregar Producto - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { 
    background: linear-gradient(to right, #74ebd5, #ACB6E5);
    min-height: 100vh;
}
.card {
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
.btn-action {
    transition: transform 0.2s;
}
.btn-action:hover {
    transform: scale(1.05);
}
</style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card p-4">
                <h3 class="card-title text-center mb-4 text-primary"><i class="bi bi-box-seam"></i> Agregar Producto</h3>

                <?php if($mensaje): ?>
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <?= $mensaje ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Código</label>
                        <input type="text" name="codigo" class="form-control form-control-lg" placeholder="Ingrese código" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control form-control-lg" placeholder="Ingrese nombre del producto" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipo de Medida</label>
                        <select name="tipo_medida" class="form-select form-select-lg" required>
                            <option value="unidad">Unidad</option>
                            <option value="metros">Metros</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stock (si aplica)</label>
                        <input type="number" name="stock" class="form-control form-control-lg" value="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Metros (si aplica)</label>
                        <input type="number" step="0.01" name="metros" class="form-control form-control-lg" value="0">
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" name="guardar" class="btn btn-success btn-lg btn-action"><i class="bi bi-check-circle"></i> Guardar</button>
                        <a href="admin_productos.php" class="btn btn-secondary btn-lg btn-action"><i class="bi bi-arrow-left-circle"></i> Regresar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

