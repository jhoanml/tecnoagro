<?php
include 'conexion.php';
session_start();

// Solo admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'administrador') {
    echo "<script>alert('Acceso denegado'); window.location.href='login.php';</script>";
    exit();
}

$id = intval($_GET['id']);
$usuario = $conn->query("SELECT * FROM usuarios WHERE id = $id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $ocupacion = $_POST['ocupacion'];
    $grado = $_POST['grado'];
    $correo = $_POST['correo'];
    $rol = $_POST['rol'];

    $sql = "UPDATE usuarios SET 
            nombre='$nombre', 
            ocupacion='$ocupacion', 
            grado='$grado', 
            correo='$correo', 
            rol='$rol'
            WHERE id=$id";
    $conn->query($sql);

    echo "<script>alert('Usuario actualizado correctamente'); window.location.href='usuarios.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Usuario</title>
<style>
  body {font-family: Arial; background: #f4f6f8; margin: 0; padding: 40px;}
  form {max-width: 500px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);}
  input, select {width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 5px;}
  button {background: #2e7d32; color: white; border: none; padding: 10px 20px; border-radius: 5px;}
  a {display: inline-block; margin-top: 10px; color: #1976d2;}
</style>
</head>
<body>
  <form method="POST">
    <h2>✏️ Editar Usuario</h2>
    <input type="text" name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
    <input type="text" name="ocupacion" value="<?= htmlspecialchars($usuario['ocupacion']) ?>" required>
    <input type="text" name="grado" value="<?= htmlspecialchars($usuario['grado']) ?>" >
    <input type="email" name="correo" value="<?= htmlspecialchars($usuario['correo']) ?>" required>

    <label for="rol">Rol:</label>
    <select name="rol">
      <option value="estudiante" <?= $usuario['rol'] == 'estudiante' ? 'selected' : '' ?>>Estudiante</option>
      <option value="administrador" <?= $usuario['rol'] == 'administrador' ? 'selected' : '' ?>>Administrador</option>
    </select>

    <button type="submit">💾 Guardar Cambios</button>
    <a href="usuarios.php">⬅ Volver</a>
  </form>
</body>
</html>