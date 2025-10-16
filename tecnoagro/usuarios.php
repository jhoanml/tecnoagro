<?php
include 'conexion.php';
session_start();

// Verificar sesión y rol
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'administrador') {
    echo "<script>alert('Acceso denegado'); window.location.href='login.php';</script>";
    exit();
}

// Eliminar usuario si se pasa ?eliminar=id
if (isset($_GET['eliminar'])) {
    $id_eliminar = intval($_GET['eliminar']);
    // Evitar que un admin se borre a sí mismo
    if (isset($_SESSION['id']) && $_SESSION['id'] == $id_eliminar) {
        echo "<script>alert('No puedes eliminar tu propia cuenta mientras estás logueado.'); window.location.href='usuarios.php';</script>";
        exit();
    }
    // Eliminar usuario
    if ($conn->query("DELETE FROM usuarios WHERE id = $id_eliminar")) {
        echo "<script>alert('Usuario eliminado correctamente'); window.location.href='usuarios.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error al eliminar usuario: " . addslashes($conn->error) . "'); window.location.href='usuarios.php';</script>";
        exit();
    }
}

// Ejecutar consulta de usuarios
$sql = "SELECT * FROM usuarios ORDER BY id DESC";
$result = $conn->query($sql);

// Si la consulta falla, mostrar error legible
if ($result === false) {
    echo "<h2>Error en la consulta a la base de datos</h2>";
    echo "<p>" . htmlspecialchars($conn->error) . "</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Administrar Usuarios - TecnoAgro</title>
  <style>
    body {font-family: Arial, sans-serif; background: #f7f9fa; margin: 0; padding: 20px;}
    h1 {text-align: center;}
    .top {display:flex; justify-content:space-between; align-items:center; gap:10px;}
    .btn {padding: 6px 10px; text-decoration: none; border-radius: 5px; font-size:0.9rem;}
    .volver {background:#555; color:white;}
    .nuevo {background:#2e7d32; color:white;}
    table {width:100%; border-collapse: collapse; margin-top: 20px;}
    th, td {padding: 10px; border: 1px solid #ccc; text-align:left;}
    th {background-color: #2e7d32; color:white;}
    tr:nth-child(even){ background:#f2f2f2; }
    .editar {background:#1976d2; color:white; padding:6px 8px; border-radius:4px; text-decoration:none;}
    .eliminar {background:#c62828; color:white; padding:6px 8px; border-radius:4px; text-decoration:none;}
  </style>
</head>
<body>
  <div class="top">
    <h1>👥 Administrar Usuarios</h1>
    <div>
      <a class="btn volver" href="inicio1.php">⬅ Volver</a>
      <a class="btn nuevo" href="index.php">➕ Nuevo usuario</a>
    </div>
  </div>

  <?php if ($result->num_rows === 0): ?>
    <p style="text-align:center; margin-top:30px;">No hay usuarios registrados.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Ocupación</th>
          <th>Grado</th>
          <th>Correo</th>
          <th>Rol</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($fila = $result->fetch_assoc()): ?>
          <tr>
            <td><?= (int)$fila['id'] ?></td>
            <td><?= htmlspecialchars($fila['nombre']) ?></td>
            <td><?= htmlspecialchars($fila['ocupacion']) ?></td>
            <td><?= htmlspecialchars($fila['grado']) ?></td>
            <td><?= htmlspecialchars($fila['correo']) ?></td>
            <td><?= htmlspecialchars($fila['rol']) ?></td>
            <td>
              <a class="editar" href="editar_usuario.php?id=<?= (int)$fila['id'] ?>">✏️ Editar</a>
              <?php if (isset($_SESSION['id']) && $_SESSION['id'] == $fila['id']): ?>
                <!-- No permitir eliminar a sí mismo -->
                <span style="margin-left:8px;color:#777;font-size:0.9rem;">(tu cuenta)</span>
              <?php else: ?>
                <a class="eliminar" href="usuarios.php?eliminar=<?= (int)$fila['id'] ?>" onclick="return confirm('¿Seguro que quieres eliminar este usuario?')">🗑 Eliminar</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php endif; ?>

</body>
</html>
