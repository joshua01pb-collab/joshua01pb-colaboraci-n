<?php
session_start();

// Obtenemos y limpiamos el error de la sesión
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeonTech - Iniciar Sesión</title>
    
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
        }

        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: radial-gradient(circle at 30% 30%, #16233b, #0a0f24);
            margin: 0;
            color: var(--text-light);
        }

        .login-container {
            background: var(--bg-dark);
            backdrop-filter: blur(12px);
            padding: 45px 40px;
            border-radius: 20px;
            box-shadow: 0 10px 40px var(--primary-glow);
            width: 380px;
            text-align: center;
            border: 1px solid rgba(59, 130, 246, 0.3);
            transition: all 0.4s ease;
        }

        .login-container:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 50px rgba(59, 130, 246, 0.5);
        }

        .logo {
            font-size: 38px;
            font-weight: 700;
            color: var(--primary);
            text-shadow: 0 0 15px var(--primary-glow);
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .logo span {
            color: var(--primary-light);
        }

        .tagline {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 35px;
            letter-spacing: 1px;
        }

        h2 {
            color: var(--primary-light);
            margin: 0 0 35px 0;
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

        .password-wrapper {
            position: relative;
        }

        input {
            width: 100%;
            padding: 14px 50px 14px 16px;
            border: 1.5px solid var(--primary);
            border-radius: 10px;
            font-size: 15px;
            background: var(--input-bg);
            color: var(--text-light);
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        input::placeholder {
            color: var(--text-muted);
            opacity: 0.6;
        }

        input:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px var(--primary-glow);
            background: rgba(255, 255, 255, 0.12);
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
            background: rgba(59, 130, 246, 0.2);
            box-shadow: 0 0 12px var(--primary-glow);
            transform: translateY(-50%) scale(1.1);
        }

        button[type="submit"] {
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

        button[type="submit"]:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px var(--primary-glow);
        }

        .error {
            color: #fca5a5;
            background: rgba(239, 68, 68, 0.15);
            padding: 14px;
            border-radius: 10px;
            margin: 20px 0;
            font-size: 14px;
            border-left: 4px solid #ef4444;
            display: <?php echo !empty($error) ? 'block' : 'none'; ?>;
        }

        .toggle-form {
            margin-top: 25px;
            font-size: 14px;
            color: var(--text-muted);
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

        <h2>Iniciar Sesión</h2>

        <?php if (!empty($error)): ?>
            <div class="error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="login_procesar.php" method="POST">
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" required 
                       placeholder="ejemplo@neontech.com">
            </div>

            <div class="form-group">
                <label for="contrasena">Contraseña</label>
                <div class="password-wrapper">
                    <input type="password" id="contrasena" name="contrasena" required 
                           placeholder="••••••••">
                    <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                </div>
            </div>

            <button type="submit" name="iniciar_sesion">Iniciar Sesión</button>
        </form>

        <div class="toggle-form">
            <a href="registrousuarios.php">¿No tienes cuenta? Regístrate</a>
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