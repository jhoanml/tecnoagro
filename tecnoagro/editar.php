<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar curso - TecnoAgro</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <h1>Editar curso</h1>
    <nav>
      <a href="index.php">Inicio</a>
      <a href="admin.php">Volver al panel</a>
    </nav>
  </header>

  <main>
    <?php
    if (isset($_GET['id'])) {
      $id = intval($_GET['id']);
      $curso = $conn->query("SELECT * FROM cursos WHERE id=$id")->fetch_assoc();

      if (!$curso) {
        echo "<p>Curso no encontrado.</p>";
      } else {
    ?>

    <form method="POST" action="">
      <label>Título:</label>
      <input type="text" name="titulo" value="<?php echo $curso['titulo']; ?>" required>

      <label>Descripción:</label>
      <textarea name="descripcion" required><?php echo $curso['descripcion']; ?></textarea>

      <label>Categoría:</label>
      <select name="categoria" required>
        <?php
        $cat = $conn->query("SELECT * FROM categorias");
        while($c = $cat->fetch_assoc()) {
          $sel = ($c['id'] == $curso['categoria_id']) ? 'selected' : '';
          echo "<option value='{$c['id']}' $sel>{$c['nombre']}</option>";
        }
        ?>
      </select>

      <button type="submit" name="guardar">Guardar cambios</button>
    </form>

    <?php
        if (isset($_POST['guardar'])) {
          $titulo = $_POST['titulo'];
          $descripcion = $_POST['descripcion'];
          $categoria = $_POST['categoria'];

          $update = "UPDATE cursos SET titulo='$titulo', descripcion='$descripcion', categoria_id='$categoria' WHERE id=$id";

          if ($conn->query($update)) {
            echo "<p class='exito'>✅ Curso actualizado correctamente.</p>";
            echo "<meta http-equiv='refresh' content='1;url=admin.php'>";
          } else {
            echo "<p class='error'>❌ Error al actualizar el curso.</p>";
          }
        }
      }
    } else {
      echo "<p>No se seleccionó ningún curso.</p>";
    }
    ?>
  </main>
</body>
</html>