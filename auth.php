<?php
// auth.php
session_start();

// Si no hay sesión o no es administrador → redirigir
if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['idrol']) || $_SESSION['idrol'] != 1) {
    header("Location: login.php");
    exit();
}

// Opcional: verificar que la cuenta siga activa
// (puedes agregar más validaciones aquí si quieres)
?>