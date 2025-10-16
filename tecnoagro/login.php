<?php
include("conexion.php");
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión - TecnoAgro</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    

    main {
      max-width: 450px;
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

    input {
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

    .error {
      background: #f8d7da;
      color: #721c24;
    }

    .exito {
      background: #d4edda;
      color: #155724;
    }

    .link {
      text-align: center;
      margin-top: 15px;
    }

    .link a {
      color: #02733e;
      text-decoration: none;
      font-weight: bold;
    }

    .link a:hover {
      text-decoration: underline;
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
  <h2>Iniciar Sesión</h2>

  <form action="validacion.php" method="post">
    <label for="correo">Correo electrónico:</label>
    <input type="email" name="correo" id="correo" required>

    <label for="contrasena">Contraseña:</label>
    <input type="password" name="contrasena" id="contrasena" required>

    <button type="submit" name="entrar">Entrar</button>
  </form>

  <div class="link">
    ¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a>
  </div>
</main>
</body>
</html>