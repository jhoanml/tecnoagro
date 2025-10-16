<?php
include 'conexion.php';
session_start();

if (!isset($_POST['correo']) || !isset($_POST['contrasena'])) {
    echo "<script>alert('⚠️ Faltan datos del formulario.'); window.location.href='login.php';</script>";
    exit();
}

$correo = $conn->real_escape_string($_POST['correo']);
$contrasena = $_POST['contrasena'];

// Buscar el usuario
$sql = "SELECT * FROM usuarios WHERE correo = '$correo' LIMIT 1";
$resultado = $conn->query($sql);

if ($resultado && $resultado->num_rows > 0) {
    $usuario = $resultado->fetch_assoc();

    // Verificar contraseña cifrada
    if (password_verify($contrasena, $usuario['contrasena'])) {
        // Crear variables de sesión
        $_SESSION['id'] = $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['correo'] = $usuario['correo'];
        $_SESSION['rol'] = $usuario['rol'];

        // Redirección según el rol
        if ($usuario['rol'] === 'administrador') {
            echo "<script>
              alert('👨‍💼 Bienvenido administrador {$usuario['nombre']}');
              window.location.href='inicio1.php';
            </script>";
            exit();
        } elseif ($usuario['rol'] === 'estudiante') {
            echo "<script>
              alert('👨‍🎓 Bienvenido estudiante {$usuario['nombre']}');
              window.location.href='inicio2.php';
            </script>";
            exit();
        } else {
            echo "<script>
              alert('⚠️ Rol desconocido. Contacta al administrador.');
              window.location.href='login.php';
            </script>";
            exit();
        }
    } else {
        echo "<script>alert('❌ Contraseña incorrecta'); window.location.href='login.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('⚠️ No se encontró una cuenta con ese correo'); window.location.href='index.php';</script>";
    exit();
}
?>