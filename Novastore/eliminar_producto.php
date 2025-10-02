<?php
require 'inc/db.php';
check_login();

// Validar ID recibido
$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header("Location: productos.php");
    exit;
}

// Borrar producto
$stmt = $mysqli->prepare("DELETE FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

// Redirigir de regreso
header("Location: productos.php?msg=Producto eliminado");
exit;
?>
