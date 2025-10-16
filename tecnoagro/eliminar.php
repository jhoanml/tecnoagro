<?php include("conexion.php");

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);

  // Obtener el nombre del archivo de video
  $video = $conn->query("SELECT video_url FROM cursos WHERE id=$id")->fetch_assoc()['video_url'] ?? '';

  // Eliminar de la base de datos
  $conn->query("DELETE FROM cursos WHERE id=$id");

  // Eliminar archivo físico si existe
  if ($video && file_exists(__DIR__ . "/uploads/" . $video)) {
    unlink(__DIR__ . "/uploads/" . $video);
  }

  header("Location: admin.php");
  exit;
} else {
  echo "ID no especificado.";
}
?>