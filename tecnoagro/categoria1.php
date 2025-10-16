<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Cursos por categoría - TecnoAgro</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <h1>TecnoAgro</h1>
     <img src="img/escudo.png" alt="" height="90px" style="position:relative; right:480px">
    <nav>
      <a href="inicio1.php">Inicio</a>
      <a href="subir.php">Subir curso</a>
    </nav>
  </header>

  <main>
    <?php
    if (isset($_GET['id'])) {
      $cat_id = intval($_GET['id']);

      // Obtener nombre de la categoría
      $cat_nombre = $conn->query("SELECT nombre FROM categorias WHERE id = $cat_id")->fetch_assoc()['nombre'] ?? 'Desconocida';

      echo "<h2>Cursos en la categoría: <span class='categoria-titulo'>$cat_nombre</span></h2>";

      $sql = "SELECT * FROM cursos WHERE categoria_id = $cat_id ORDER BY fecha_subida DESC";
      $result = $conn->query($sql);

      echo "<div class='cursos'>";
      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          echo "<div class='curso'>
                  <video src='uploads/{$row['video_url']}' controls></video>
                  <h3>{$row['titulo']}</h3>
                  <p>{$row['descripcion']}</p>
                </div>";
        }
      } else {
        echo "<p>No hay cursos aún en esta categoría.</p>";
      }
      echo "</div>";
    } else {
      echo "<p>Categoría no seleccionada.</p>";
    }
    ?>
  </main>
</body>
</html>