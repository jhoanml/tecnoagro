<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Subir curso - TecnoAgro</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
  

    main {
      max-width: 700px;
      margin: 40px auto;
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #02733e;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    label {
      font-weight: bold;
    }

    input[type="text"], textarea, select {
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 1em;
    }

    input[type="file"] {
      border: 1px solid #ccc;
      padding: 8px;
      border-radius: 6px;
      background: #fafafa;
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
      padding: 10px;
      margin-top: 15px;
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
    <img src="img/escudo.png" alt="" height="90px" style="position:relative; right:490px">
    <nav>
      <a href="inicio1.php">Inicio</a>
      <a href="admin.php">Administrar</a>
    </nav>
  </header>

  <main>
    <h2>Subir un nuevo curso</h2>

    <?php
    if (isset($_POST['subir'])) {
      $titulo = $conn->real_escape_string($_POST['titulo']);
      $descripcion = $conn->real_escape_string($_POST['descripcion']);
      $categoria_id = intval($_POST['categoria']);

      $directorio = "uploads/";
      if (!is_dir($directorio)) mkdir($directorio, 0777, true);

      if (isset($_FILES['video']) && $_FILES['video']['error'] == 0) {
        $nombreArchivo = date("Y-m-d H-i-s") . "_" . basename($_FILES["video"]["name"]);
        $rutaDestino = $directorio . $nombreArchivo;

        if (move_uploaded_file($_FILES["video"]["tmp_name"], $rutaDestino)) {
          $sql = "INSERT INTO cursos (titulo, descripcion, video_url, categoria_id) 
                  VALUES ('$titulo', '$descripcion', '$nombreArchivo', $categoria_id)";
          if ($conn->query($sql)) {
            echo "<div class='mensaje exito'>✅ Curso subido correctamente.</div>";
          } else {
            echo "<div class='mensaje error'>❌ Error al guardar en la base de datos.</div>";
          }
        } else {
          echo "<div class='mensaje error'>❌ Error al mover el archivo al servidor.</div>";
        }
      } else {
        echo "<div class='mensaje error'>⚠️ Debes seleccionar un archivo de video válido.</div>";
      }
    }
    ?>

    <form action="" method="POST" enctype="multipart/form-data">
      <label for="titulo">Título del curso:</label>
      <input type="text" name="titulo" id="titulo" required>

      <label for="descripcion">Descripción:</label>
      <textarea name="descripcion" id="descripcion" rows="4" required></textarea>

      <label for="categoria">Categoría o Subcategoría:</label>
      <select name="categoria" id="categoria" required>
        <option value="">Seleccionar...</option>
        <?php
        // Función recursiva para mostrar jerarquía de categorías
        function listarOpciones($conn, $padre_id = NULL, $prefijo = "") {
          $sql = is_null($padre_id)
            ? "SELECT * FROM categorias WHERE parent_id IS NULL ORDER BY nombre ASC"
            : "SELECT * FROM categorias WHERE parent_id = $padre_id ORDER BY nombre ASC";
          $res = $conn->query($sql);
          while($cat = $res->fetch_assoc()) {
            echo "<option value='{$cat['id']}'>$prefijo{$cat['nombre']}</option>";
            listarOpciones($conn, $cat['id'], $prefijo . "→ ");
          }
        }
        listarOpciones($conn);
        ?>
      </select>

      <label for="video">Archivo de video (MP4, MKV, AVI...):</label>
      <input type="file" name="video" id="video" accept="video/*" required>

      <button type="submit" name="subir">Subir curso</button>
    </form>
  </main>
</body>
</html>
