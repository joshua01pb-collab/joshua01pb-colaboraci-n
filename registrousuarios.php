<?php
// 1. CONEXIÓN A LA BASE DE DATOS
$servidor = "localhost";
$user     = "root";
$clave    = "";
$basedato = "computo";

$conn = mysqli_connect($servidor, $user, $clave, $basedato);
if (!$conn) {
    die("Conexión fallida: " . mysqli_connect_error());
}
$conn->set_charset("utf8mb4");

$mensaje_html = "";
// Variables para persistencia de datos en el formulario
$nombre_prev   = "";
$email_prev    = "";
$telefono_prev = "";

// 2. PROCESAMIENTO DEL FORMULARIO
if (isset($_POST['registrar'])) {
    $idrol      = (int)($_POST['idrol'] ?? 0);
    $nombre     = trim($_POST['nombre'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';
    $telefono   = trim($_POST['telefono'] ?? '');

    // Guardamos valores para rellenar el formulario si falla
    $nombre_prev   = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');
    $email_prev    = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $telefono_prev = htmlspecialchars($telefono, ENT_QUOTES, 'UTF-8');

    // Validaciones básicas
    if (empty($nombre) || empty($email) || empty($contrasena) || empty($telefono) || $idrol <= 0) {
        $mensaje_html = "<div class='mensaje error'>Todos los campos son obligatorios.</div>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje_html = "<div class='mensaje error'>El correo electrónico no es válido.</div>";
    } elseif (strlen($contrasena) < 6) {
        $mensaje_html = "<div class='mensaje error'>La contraseña debe tener al menos 6 caracteres.</div>";
    } else {
        // VERIFICACIÓN DE DUPLICADOS (email ya existe)
        $stmtCheck = $conn->prepare("SELECT email FROM usuarios WHERE email = ?");
        $stmtCheck->bind_param("s", $email);
        $stmtCheck->execute();
        $resultadoCheck = $stmtCheck->get_result();

        if ($resultadoCheck->num_rows > 0) {
            $mensaje_html = "<div class='mensaje error'>El correo <strong>" . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</strong> ya está registrado.</div>";
        } else {
            // ENCRIPTACIÓN DE CONTRASEÑA (segura con bcrypt)
            $hash_contrasena = password_hash($contrasena, PASSWORD_DEFAULT);

            // INSERCIÓN SEGURA
            $stmtIns = $conn->prepare("
                INSERT INTO usuarios (idrol, nombre, email, contrasena, telefono, fecha_registro, estado) 
                VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP, 'activo')
            ");
            
            $stmtIns->bind_param("issss", $idrol, $nombre, $email, $hash_contrasena, $telefono);

            if ($stmtIns->execute()) {
                $mensaje_html = "<div class='mensaje success'>¡Usuario registrado con éxito! Ya puedes <a href='login.php' style='color: #60a5fa; font-weight: bold;'>iniciar sesión</a>.</div>";
                // Limpiar campos tras éxito
                $nombre_prev = $email_prev = $telefono_prev = "";
            } else {
                $mensaje_html = "<div class='mensaje error'>Error al registrar: " . htmlspecialchars($stmtIns->error, ENT_QUOTES, 'UTF-8') . "</div>";
            }
            $stmtIns->close();
        }
        $stmtCheck->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeonTech - Registro de Usuarios</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        :root {
            --primary: #3b82f6;
            --primary-light: #60a5fa;
            --primary-glow: rgba(59, 130, 246, 0.45);
            --text-light: #f0f6ff;
            --text-muted: #a8c7fa;
            --bg-dark: rgba(10, 22, 51, 0.92);
            --input-bg: rgba(255, 255, 255, 0.06);
            --success: #10b981;
            --error: #ef4444;
        }

        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: radial-gradient(circle at 30% 30%, #16233b, #0a0f24);
            margin: 0;
            padding: 20px;
            color: var(--text-light);
        }

        .login-container {
            background: var(--bg-dark);
            backdrop-filter: blur(12px);
            padding: 45px 40px;
            border-radius: 20px;
            box-shadow: 0 10px 40px var(--primary-glow);
            width: 100%;
            max-width: 400px;
            text-align: center;
            border: 1px solid rgba(59, 130, 246, 0.3);
            transition: all 0.4s ease;
        }

        .login-container:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 50px rgba(59, 130, 246, 0.5);
        }

        .logo {
            font-size: 36px;
            font-weight: 700;
            color: var(--primary);
            text-shadow: 0 0 15px var(--primary-glow);
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .logo span { color: var(--primary-light); }

        .tagline {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 30px;
        }

        h2 {
            color: var(--primary-light);
            margin-bottom: 30px;
            font-weight: 600;
            text-shadow: 0 0 10px var(--primary-glow);
        }

        .form-group {
            margin-bottom: 25px;
            text-align: left;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: var(--text-muted);
            font-weight: 500;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid var(--primary);
            border-radius: 10px;
            font-size: 15px;
            background: var(--input-bg);
            color: var(--text-light);
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        input::placeholder, select option {
            color: var(--text-muted);
            opacity: 0.7;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px var(--primary-glow);
            background: rgba(255, 255, 255, 0.12);
        }

        .password-wrapper {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 50%;
            background: rgba(59, 130, 246, 0.08);
        }

        .password-toggle:hover,
        .password-toggle.active {
            color: var(--primary-light);
            background: rgba(59, 130, 246, 0.25);
            box-shadow: 0 0 12px var(--primary-glow);
            transform: translateY(-50%) scale(1.12);
        }

        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.4s ease;
            box-shadow: 0 5px 20px var(--primary-glow);
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px var(--primary-glow);
        }

        .mensaje {
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 14px;
            text-align: center;
        }

        .mensaje.success {
            background: rgba(16, 185, 129, 0.15);
            color: #10b981;
            border-left: 4px solid #10b981;
        }

        .mensaje.error {
            background: rgba(239, 68, 68, 0.15);
            color: #ef4444;
            border-left: 4px solid #ef4444;
        }

        .toggle-form {
            margin-top: 25px;
            font-size: 14px;
        }

        .toggle-form a {
            color: var(--primary-light);
            text-decoration: none;
            font-weight: 600;
        }

        .toggle-form a:hover {
            color: var(--primary);
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="logo">Neon<span>Tech</span></div>
        <div class="tagline">Innovación y Tecnología</div>

        <h2>Crear Cuenta</h2>

        <?php if ($mensaje_html): ?>
            <?php echo $mensaje_html; ?>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nombre Completo</label>
                <input type="text" name="nombre" placeholder="Nombre completo" 
                       value="<?php echo $nombre_prev; ?>" required>
            </div>

            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" name="email" placeholder="correo@ejemplo.com" 
                       value="<?php echo $email_prev; ?>" required>
            </div>

            <div class="form-group">
                <label>Contraseña</label>
                <div class="password-wrapper">
                    <input type="password" name="contrasena" id="contrasena" placeholder="••••••••" required>
                    <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                </div>
            </div>

            <div class="form-group">
                <label>Teléfono</label>
                <input type="tel" name="telefono" placeholder="8090000000" 
                       value="<?php echo $telefono_prev; ?>" required>
            </div>

            <div class="form-group">
                <label>Asignar Rol</label>
                <select name="idrol" required>
                    <option value="">Seleccione Rol</option>
                    <option value="1">Administrador</option>
                    <option value="2">Usuarios</option>
                    <option value="3">Gestión</option>
                    <option value="4">Soporte técnico</option>
                    <option value="5">Ventas</option>
                    <option value="6">Reportes</option>
                </select>
            </div>

            <button type="submit" name="registrar">Registrar Usuario</button>
        </form>

        <div class="toggle-form">
            <a href="login.php">¿Ya tienes cuenta? Inicia Sesión</a>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#contrasena');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
            this.classList.toggle('active');
        });
    </script>

</body>
</html>