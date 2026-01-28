<?php
session_start();

// 1. CONEXIÓN A LA BASE DE DATOS
$conn = new mysqli("localhost", "root", "", "computo");

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Variable para errores
$error = "";

if (isset($_POST['iniciar_sesion'])) {
    $email = trim($_POST['email'] ?? '');
    $pass  = trim($_POST['contrasena'] ?? '');

    if (empty($email) || empty($pass)) {
        $error = "Debes completar el correo electrónico y la contraseña.";
    } else {
        // Consulta segura con prepared statement
        $stmt = $conn->prepare("SELECT idusuario, idrol, nombre, email, contrasena, estado 
                                FROM usuarios 
                                WHERE email = ? 
                                LIMIT 1");
        
        if (!$stmt) {
            $error = "Error en la preparación de la consulta: " . $conn->error;
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();

                // Verificar estado de la cuenta
                if ($user['estado'] !== 'activo') {
                    $error = "Tu cuenta está inactiva. Contacta al administrador.";
                }
                // Verificar contraseña (ahora segura con password_verify)
                elseif (!password_verify($pass, $user['contrasena'])) {
                    $error = "La contraseña es incorrecta.";
                } else {
                    // ¡Login exitoso!
                    $_SESSION['usuario_id'] = $user['idusuario'];
                    $_SESSION['idrol']      = $user['idrol'];
                    $_SESSION['nombre']     = $user['nombre'];
                    $_SESSION['email']      = $user['email'];

                    // Opcional: regenerar ID de sesión por seguridad
                    session_regenerate_id(true);

                    // Opcional: registrar último login
                    // $update = $conn->prepare("UPDATE usuarios SET ultimo_login = NOW() WHERE idusuario = ?");
                    // $update->bind_param("i", $user['idusuario']);
                    // $update->execute();

                    header("Location: index.php");
                    exit();
                }
            } else {
                $error = "El correo <strong>" . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</strong> no está registrado.<br>";
                $error .= "¿Aún no tienes cuenta? <a href=\"registrousuarios.php\">Regístrate aquí</a>";
            }

            $stmt->close();
        }
    }

    // Si hubo error, guardamos en sesión y volvemos al login
    if ($error !== "") {
        $_SESSION['login_error'] = $error;
        header("Location: login.php");
        exit();
    }
}

// Cerrar conexión
$conn->close();

// Acceso directo → redirigir al login
header("Location: login.php");
exit();
?>