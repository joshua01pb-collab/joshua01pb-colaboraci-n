<?php
// auth.php - Protección para páginas solo de administradores

session_start();

// 1. Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['idrol'])) {
    // No está logueado → redirigir al login
    header("Location: login.php");
    exit();
}

// 2. Verificar que sea ADMINISTRADOR (idrol = 1)
if ($_SESSION['idrol'] != 1) {
    // No es admin → redirigir a página de acceso denegado o al dashboard normal
    header("Location: acceso_denegado.php");   // o a index.php, dashboard.php, etc.
    exit();
}

// Opcional: puedes refrescar los datos del usuario desde la BD cada vez (más seguro)
include 'conexion.php'; // tu archivo de conexión a la BD

$id_usuario = $_SESSION['usuario_id'];

$stmt = $conn->prepare("SELECT idrol, nombre, email, estado FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if (!$usuario || $usuario['estado'] !== 'activo' || $usuario['idrol'] != 1) {
    session_destroy();
    header("Location: login.php?error=sesion_invalida");
    exit();
}

// Si llegamos aquí → es administrador válido
// Puedes definir variables globales si las necesitas
$nombre_admin = $usuario['nombre'];
?>