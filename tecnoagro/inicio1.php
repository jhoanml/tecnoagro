<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>TecnoAgro - Cursos</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <h1>TecnoAgro</h1>
    <img src="img/escudo.png" alt="" height="90px" style="position:relative; right:420px">
    <nav>
      <a href="inicio1.php">Inicio</a>
      <a href="subir.php">Subir curso</a>
      <a href="admin.php">Administrar </a>
    </nav>
  </header>

  <main>
  <section class="categorias">
  <h2>Categorías</h2>
  <div class="lista-categorias">
    <?php
    function mostrarEnlaces($conn, $parent_id = NULL, $nivel = 0) {
      $sql = is_null($parent_id)
        ? "SELECT * FROM categorias WHERE parent_id IS NULL ORDER BY nombre ASC"
        : "SELECT * FROM categorias WHERE parent_id = $parent_id ORDER BY nombre ASC";
      $res = $conn->query($sql);
      while($row = $res->fetch_assoc()) {
        echo "<div style='margin-left:".($nivel*15)."px'>
                <a href='categoria1.php?id={$row['id']}' class='categoria-link'>{$row['nombre']}</a>
              </div>";
        mostrarEnlaces($conn, $row['id'], $nivel+1);
      }
    }
    mostrarEnlaces($conn);
    ?>
  </div>
</section>

    <h2>Últimos cursos</h2>
    <div class="cursos">
      <?php
      $sql = "SELECT cursos.*, categorias.nombre AS categoria 
              FROM cursos 
              LEFT JOIN categorias ON cursos.categoria_id = categorias.id 
              ORDER BY cursos.fecha_subida DESC";
      $result = $conn->query($sql);
      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          echo "<div class='curso'>
                  <video src='uploads/{$row['video_url']}' controls></video>
                  <h3>{$row['titulo']}</h3>
                  <p>{$row['descripcion']}</p>
                  <a href='categoria.php?id={$row['categoria_id']}' class='categoria'>{$row['categoria']}</a>
                </div>";
        }
      } else {
        echo "<p>No hay cursos aún.</p>";
      }
      ?>
    </div>
  </main>
</body>
</html>