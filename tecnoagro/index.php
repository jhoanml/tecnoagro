<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro - TecnoAgro</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
  

    main {
      max-width: 500px;
      margin: 40px auto;
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #02733e;
      margin-bottom: 20px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    label {
      font-weight: bold;
    }

    input, select {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1em;
    }

    button {
      background: #02733e;
      color: white;
      border: none;
      padding: 12px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 1em;
    }

    button:hover {
      background: #03994c;
    }

    .mensaje {
      text-align: center;
      margin-top: 15px;
      padding: 10px;
      border-radius: 6px;
    }

    .exito {
      background: #d4edda;
      color: #155724;
    }

    .error {
      background: #f8d7da;
      color: #721c24;
    }
  </style>
</head>
<body>
<header>
  <h1>TecnoAgro</h1>
  <nav>

    <a href="index.php">Registro</a>
    <a href="login.php">Iniciar Sesión</a>
  </nav>
</header>

<main>
  <h2>Registro de Usuario</h2>

  <?php
  if (isset($_POST['registrar'])) {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $ocupacion = $conn->real_escape_string($_POST['ocupacion']);
    $grado = $conn->real_escape_string($_POST['grado']);
    $correo = $conn->real_escape_string($_POST['correo']);
    $contrasena = ($_POST['contrasena']);
    $rol = $conn->real_escape_string($_POST['rol']);

    $check = $conn->query("SELECT id FROM usuarios WHERE correo='$correo'");
    if ($check->num_rows > 0) {
      echo "<div class='mensaje error'>⚠️ Este correo ya está registrado.</div>";
    } else {
      $sql = "INSERT INTO usuarios (nombre, ocupacion, grado, correo, contrasena, rol)
              VALUES ('$nombre', '$ocupacion', '$grado', '$correo', '$contrasena', '$rol')";
      if ($conn->query($sql)) {
        echo "<div class='mensaje exito'>✅ Registro exitoso. Ya puedes iniciar sesión.</div>";
      } else {
        echo "<div class='mensaje error'>❌ Error al registrar. Intenta nuevamente.</div>";
      }
    }
  }
  ?>

  <form method="POST">
    <label for="nombre">Nombre completo:</label>
    <input type="text" name="nombre" id="nombre" required>

    <label for="ocupacion">Ocupación:</label>
    <input type="text" name="ocupacion" id="ocupacion" placeholder="Ejemplo: Estudiante, Docente, Agricultor">

    <label for="grado">Grado (si aplica):</label>
    <select name="grado" id="grado">
      <option value="">Seleccionar...</option>
      <option>6°</option>
      <option>7°</option>
      <option>8°</option>
      <option>9°</option>
      <option>10°</option>
      <option>11°</option>
    </select>

    <label for="correo">Correo electrónico:</label>
    <input type="email" name="correo" id="correo" required>

    <label for="contrasena">Contraseña:</label>
    <input type="password" name="contrasena" id="contrasena" required>
    <input type="hidden" name="rol" value="estudiante">

    <button type="submit" name="registrar">Registrarme</button>
  </form>
</main>

</body>
</html>