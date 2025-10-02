<?php
require 'inc/db.php';
check_login();

$id = intval($_GET['id'] ?? 0);
if (!$id) { 
    header("Location: dashboard.php"); 
    exit; 
}

$mensaje = '';

// Guardar cambios
if (isset($_POST['guardar'])) {
    $codigo = trim($_POST['codigo'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $tipo_medida = $_POST['tipo_medida'] ?? 'unidad';
    $stock = (int)($_POST['stock'] ?? 0);
    $metros = (float)($_POST['metros'] ?? 0);

    if ($codigo === '' || $nombre === '') {
        $mensaje = "¡Código y Nombre no pueden estar vacíos!";
    } else {
        if ($tipo_medida === 'unidad') $metros = 0;
        else $stock = 0;

        $stmt = $mysqli->prepare("UPDATE productos SET codigo=?, nombre=?, descripcion=?, tipo_medida=?, stock=?, metros=? WHERE id=?");
        if ($stmt) {
            // Tipos corregidos: s=string, i=int, d=float
            $stmt->bind_param('ssssidi', $codigo, $nombre, $descripcion, $tipo_medida, $stock, $metros, $id);
            if ($stmt->execute()) {
                header("Location: dashboard.php"); // Vuelve al menú principal
                exit;
            } else {
                $mensaje = "Error al actualizar: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $mensaje = "Error en la preparación de la consulta: " . $mysqli->error;
        }
    }
}

// Obtener producto
$stmt = $mysqli->prepare("SELECT * FROM productos WHERE id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$prod = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$prod) { 
    header("Location: dashboard.php"); 
    exit; 
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Editar Producto - NovaStore</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <a href="dashboard.php" class="btn btn-outline-secondary mb-3">&larr; Volver al menú</a>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Editar Producto</h4>
        </div>
        <div class="card-body">
            <?php if ($mensaje): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($mensaje) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Código <span class="text-danger">*</span></label>
                    <input name="codigo" class="form-control" value="<?= htmlspecialchars($prod['codigo']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nombre <span class="text-danger">*</span></label>
                    <input name="nombre" class="form-control" value="<?= htmlspecialchars($prod['nombre']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control"><?= htmlspecialchars($prod['descripcion']) ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tipo de Medida</label>
                    <select name="tipo_medida" id="tipo_medida" class="form-select">
                        <option value="unidad" <?= $prod['tipo_medida']=='unidad'?'selected':'' ?>>Unidades</option>
                        <option value="metros" <?= $prod['tipo_medida']=='metros'?'selected':'' ?>>Metros</option>
                    </select>
                </div>
                <div class="mb-3" id="campo_unidades">
                    <label class="form-label">Cantidad (Unidades)</label>
                    <input name="stock" type="number" class="form-control" value="<?= htmlspecialchars($prod['stock']) ?>" min="0">
                </div>
                <div class="mb-3" id="campo_metros">
                    <label class="form-label">Cantidad (Metros)</label>
                    <input name="metros" type="number" step="0.01" class="form-control" value="<?= htmlspecialchars($prod['metros']) ?>" min="0">
                </div>
                <button name="guardar" class="btn btn-success">💾 Guardar cambios</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const tipoMedida = document.getElementById('tipo_medida');
const campoUnidades = document.getElementById('campo_unidades');
const campoMetros = document.getElementById('campo_metros');

function toggleCampos() {
    if (tipoMedida.value === 'unidad') {
        campoUnidades.classList.remove('d-none');
        campoMetros.classList.add('d-none');
    } else {
        campoUnidades.classList.add('d-none');
        campoMetros.classList.remove('d-none');
    }
}

// Inicializar campos según el producto
toggleCampos();
tipoMedida.addEventListener('change', toggleCampos);
</script>
</body>
</html>


