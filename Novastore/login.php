<?php
require 'inc/db.php';

if (isset($_POST['login'])) {
    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $mysqli->prepare("SELECT id, usuario, password, rol FROM usuarios WHERE usuario = ?");
    $stmt->bind_param('s', $usuario);
    $stmt->execute();
    $stmt->bind_result($id, $usuario_db, $pass_db, $rol);
    if ($stmt->fetch()) {
        if ($password === $pass_db) {
            session_start();
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $usuario_db;
            $_SESSION['user_rol'] = $rol;
            header('Location: dashboard.php');
            exit;
        } else {
            $error = "Usuario o contraseña incorrectos.";
        }
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
    $stmt->close();
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Login - NovaStore</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    margin: 0;
    height: 100vh;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #FF7F50, #6A5ACD); /* tonos del logo */
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 1rem;
    padding: 2.5rem;
    max-width: 400px;
    width: 100%;
    text-align: center;
    box-shadow: 0 12px 25px rgba(0,0,0,0.3);
    animation: fadeIn 0.8s ease forwards;
    transform: translateY(-20px);
    opacity: 0;
  }
  @keyframes fadeIn {
    to { transform: translateY(0); opacity: 1; }
  }
  .logo-img {
    max-width: 120px;
    border-radius: 50%;
    border: 4px solid #6A5ACD; /* borde del color del logo */
    padding: 5px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    margin-bottom: 15px;
  }
  h3 {
    color: #333;
    font-weight: 700;
    margin-bottom: 5px;
  }
  p {
    color: #555;
    margin-bottom: 1.5rem;
  }
  input.form-control {
    border-radius: 0.5rem;
    transition: 0.3s;
  }
  input.form-control:focus {
    box-shadow: 0 0 8px #6A5ACD;
    border-color: #6A5ACD;
  }
  .btn-primary {
    background: linear-gradient(90deg, #FF7F50, #6A5ACD);
    border: none;
    border-radius: 0.5rem;
    padding: 0.6rem;
    font-weight: bold;
    transition: 0.3s;
    color: white;
    width: 100%;
  }
  .btn-primary:hover {
    transform: scale(1.05);
    opacity: 0.9;
  }
  .alert {
    margin-top: 1rem;
  }
</style>
</head>
<body>

<div class="card">
  <img src="Telerax.jpeg" alt="Logo NovaStore" class="logo-img">
  <h3>NovaStore</h3>
  <p>Inicia sesión para continuar</p>

  <?php if (!empty($error)) echo '<div class="alert alert-danger">'.htmlspecialchars($error).'</div>'; ?>

  <form method="post">
    <div class="mb-3 text-start">
      <label class="form-label">Usuario</label>
      <input type="text" name="usuario" class="form-control" placeholder="Ingrese su usuario" required>
    </div>
    <div class="mb-3 text-start">
      <label class="form-label">Contraseña</label>
      <input type="password" name="password" class="form-control" placeholder="Ingrese su contraseña" required>
    </div>
    <button name="login" class="btn btn-primary">Entrar</button>
  </form>
</div>

</body>
</html>

