<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Administrar TecnoAgro</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .tabs {
      display: flex;
      justify-content: center;
      margin: 20px;
      gap: 10px;
      flex-wrap: wrap;
    }

    .tablink {
      background: #02733e;
      color: white;
      padding: 10px 15px;
      border-radius: 6px;
      text-decoration: none;
      cursor: pointer;
      border: none;
    }

    .tablink.active {
      background: #03994c;
    }

    .tabcontent {
      display: none;
      animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    table {
      width: 95%;
      margin: 20px auto;
      border-collapse: collapse;
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    th, td {
      padding: 10px;
      border-bottom: 1px solid #eee;
      text-align: left;
    }

    th {
      background: #02733e;
      color: white;
    }

    tr:hover { background: #f4f6f7; }

    .acciones a {
      margin-right: 8px;
      text-decoration: none;
      color: #02733e;
      font-weight: bold;
    }

    .acciones a.eliminar { color: red; }

    form.categorias, form.registros {
      max-width: 600px;
      margin: 20px auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    form.categorias input, form.registros textarea {
      width: 100%;
      padding: 8px;
      margin-top: 8px;
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    form.categorias button, form.registros button {
      background: #02733e;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 6px;
      cursor: pointer;
    }

    .cat-lista, .registro-lista {
      width: 90%;
      max-width: 700px;
      margin: 0 auto 40px;
      background: white;
      border-radius: 10px;
      padding: 15px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .cat-item, .registro-item {
      border-bottom: 1px solid #eee;
      padding: 10px 0;
    }

    .registro-item small {
      color: gray;
      display: block;
      margin-bottom: 5px;
    }

    .registro-item a {
      color: red;
      text-decoration: none;
      font-weight: bold;
    }

    .registro-item p {
      white-space: pre-wrap;
      margin: 0;
    }
  </style>
</head>
<body>
  <header>
    <h1>Panel de Administración</h1>
    <img src="img/escudo.png" alt="" height="90px" style="position:relative; right:380px">
    <nav>
      <a href="inicio1.php">Inicio</a>
      <a href="subir.php">Subir curso</a>
     <a href="usuarios.php">Usuarios</a>
    </nav>
  </header>

  <main>
    <div class="tabs">
      <button class="tablink active" onclick="openTab('cursos')">Cursos</button>
      <button class="tablink" onclick="openTab('categorias')">Categorías</button>
      <button class="tablink" onclick="openTab('registrar')">Registrar datos</button>
      <button class="tablink" onclick="openTab('registros')">Ver registros</button>
    </div>

    <!-- ==================== TAB CURSOS ==================== -->
    <section id="cursos" class="tabcontent" style="display:block;">
      <h2 style="text-align:center;">Lista de cursos</h2>
      <table>
        <tr>
          <th>ID</th>
          <th>Título</th>
          <th>Descripción</th>
          <th>Categoría</th>
          <th>Video</th>
          <th>Acciones</th>
        </tr>

        <?php
        $sql = "SELECT cursos.*, categorias.nombre AS categoria FROM cursos
                LEFT JOIN categorias ON cursos.categoria_id = categorias.id
                ORDER BY cursos.fecha_subida DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['titulo']}</td>
                    <td>" . substr($row['descripcion'], 0, 60) . "...</td>
                    <td>{$row['categoria']}</td>
                    <td><video src='uploads/{$row['video_url']}' width='100' controls></video></td>
                    <td class='acciones'>
                      <a href='editar.php?id={$row['id']}'>Editar</a>
                      <a href='eliminar.php?id={$row['id']}' class='eliminar' onclick='return confirm(\"¿Eliminar este curso?\")'>Eliminar</a>
                    </td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='6' style='text-align:center;'>No hay cursos registrados</td></tr>";
        }
        ?>
      </table>
    </section>

    <!-- ==================== TAB CATEGORÍAS ==================== -->
<section id="categorias" class="tabcontent">
  <h2 style="text-align:center;">Administrar categorías y subcategorías</h2>

  <?php
  // Insertar nueva categoría
  if (isset($_POST['nueva_categoria'])) {
    $nombre = trim($_POST['nombre']);
    $padre = $_POST['padre'] != "" ? intval($_POST['padre']) : "NULL";
    if ($nombre != "") {
      $conn->query("INSERT INTO categorias (nombre, parent_id) VALUES ('$nombre', $padre)");
      echo "<p style='text-align:center;color:green;'>✅ Categoría agregada.</p>";
    }
  }

  // Eliminar categoría
  if (isset($_GET['delcat'])) {
    $id = intval($_GET['delcat']);
    // Eliminar también subcategorías relacionadas
    $conn->query("DELETE FROM categorias WHERE id=$id OR parent_id=$id");
    echo "<p style='text-align:center;color:red;'>🗑️ Categoría (y subcategorías) eliminadas.</p>";
  }

  // Función recursiva para mostrar categorías y subcategorías
  function mostrarCategorias($conn, $padre_id = NULL, $nivel = 0) {
    $query = is_null($padre_id)
      ? "SELECT * FROM categorias WHERE parent_id IS NULL ORDER BY nombre ASC"
      : "SELECT * FROM categorias WHERE parent_id = $padre_id ORDER BY nombre ASC";
    $res = $conn->query($query);

    if ($res->num_rows > 0) {
      while($cat = $res->fetch_assoc()) {
        echo "<div class='cat-item' style='margin-left:".($nivel*25)."px'>
                <strong>• {$cat['nombre']}</strong>
                <a href='admin.php?delcat={$cat['id']}' onclick='return confirm(\"¿Eliminar esta categoría y sus subcategorías?\")'>Eliminar</a>
              </div>";
        // Mostrar subcategorías (llamada recursiva)
        mostrarCategorias($conn, $cat['id'], $nivel + 1);
      }
    }
  }
  ?>

  <!-- Formulario para agregar nueva categoría -->
  <form method="POST" class="categorias">
    <label>Nombre de la nueva categoría o subcategoría:</label>
    <input type="text" name="nombre" placeholder="Ej: Riego" required>

    <label>¿Pertenece a una categoría principal?</label>
    <select name="padre">
      <option value="">Ninguna (categoría principal)</option>
      <?php
      $cat_padres = $conn->query("SELECT * FROM categorias WHERE parent_id IS NULL ORDER BY nombre ASC");
      while($c = $cat_padres->fetch_assoc()) {
        echo "<option value='{$c['id']}'>{$c['nombre']}</option>";
      }
      ?>
    </select>

    <button type="submit" name="nueva_categoria">Agregar categoría</button>
  </form>

  <!-- Listado jerárquico -->
  <div class="cat-lista">
    <h3>Lista de categorías y subcategorías:</h3>
    <?php mostrarCategorias($conn); ?>
  </div>
</section>
    <!-- ==================== TAB REGISTRAR DATOS ==================== -->
    <section id="registrar" class="tabcontent">
      <h2 style="text-align:center;">Registrar datos por fecha</h2>
      <?php
      if (isset($_POST['guardar_registro'])) {
        $contenido = trim($_POST['contenido']);
        if ($contenido != "") {
          $conn->query("INSERT INTO registros (contenido) VALUES ('" . $conn->real_escape_string($contenido) . "')");
          echo "<p style='text-align:center;color:green;'>✅ Registro guardado correctamente.</p>";
        }
      }
      ?>
      <form method="POST" class="registros">
        <label>Escribe tus datos, tareas o notas:</label>
        <textarea name="contenido" rows="8" placeholder="Ej: 15/10/2025 - Se actualizó la base de datos..." required></textarea>
        <button type="submit" name="guardar_registro">Guardar</button>
      </form>
    </section>

    <!-- ==================== TAB VER REGISTROS ==================== -->
    <section id="registros" class="tabcontent">
      <h2 style="text-align:center;">Registros guardados</h2>
      <div class="registro-lista">
        <?php
        if (isset($_GET['delreg'])) {
          $conn->query("DELETE FROM registros WHERE id=" . intval($_GET['delreg']));
          echo "<p style='text-align:center;color:red;'>🗑️ Registro eliminado.</p>";
        }

        $res = $conn->query("SELECT * FROM registros ORDER BY fecha DESC");
        if ($res->num_rows > 0) {
          while($r = $res->fetch_assoc()) {
            echo "<div class='registro-item'>
                    <small>📅 {$r['fecha']}</small>
                    <p>{$r['contenido']}</p>
                    <a href='admin.php?delreg={$r['id']}' onclick='return confirm(\"¿Eliminar este registro?\")'>Eliminar</a>
                  </div>";
          }
        } else {
          echo "<p style='text-align:center;'>No hay registros guardados.</p>";
        }
        ?>
      </div>
    </section>
  </main>

  <script>
    function openTab(tabName) {
      document.querySelectorAll('.tabcontent').forEach(tab => tab.style.display = 'none');
      document.querySelectorAll('.tablink').forEach(btn => btn.classList.remove('active'));
      document.getElementById(tabName).style.display = 'block';
      event.target.classList.add('active');
    }
  </script>
</body>
</html>