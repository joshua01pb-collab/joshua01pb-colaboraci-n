<?php
// Siempre al inicio del archivo
session_start();

// Función para convertir roles de BD a nombres más legibles y profesionales
// (la mantengo por si la necesitas después, aunque ahora no se usa en la navbar)
function mapearRolAmigable(string $rol): string {
    $mapa = [
        'admin'         => 'Administrador',
        'administrator' => 'Administrador',
        'superadmin'    => 'Super Administrador',
        'vendedor'      => 'Vendedor',
        'seller'        => 'Vendedor',
        'cliente'       => 'Cliente',
        'customer'      => 'Cliente',
        'analista'      => 'Analista',
        'support'       => 'Soporte Técnico',
        'soporte'       => 'Soporte Técnico',
        'user'          => 'Usuario',
    ];

    $rolLower = strtolower(trim($rol));
    return $mapa[$rolLower] ?? ucfirst($rolLower);
}

// Opcional: protección de página (descomenta cuando quieras)
// if (!isset($_SESSION['nombre'])) {
//     header("Location: login.php");
//     exit;
// }
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>NeonTech</title>

  <!-- Fuentes y Estilos externos -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700&display=fallback">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

  <style>
    :root {
        --primary: #3b82f6;
        --primary-hover: #2563eb;
        --primary-light: #60a5fa;
        --primary-glow: rgba(59, 130, 246, 0.45);
        --primary-glow-strong: rgba(59, 130, 246, 0.65);
        --bg-dark: #0c1a3d;
        --bg-darker: #0a1633;
        --text-light: #f0f6ff;
        --text-muted: #a8c7fa;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #0a1633 0%, #0f1e42 50%, #11284b 100%) !important;
        color: var(--text-light);
        min-height: 100vh;
    }

    /* ====================== SIDEBAR NEONTECH PRO ====================== */
    .main-sidebar {
        background: linear-gradient(180deg, #0f1e42 0%, #0a1633 100%) !important;
        border-right: 4px solid var(--primary);
        box-shadow: 0 0 50px var(--primary-glow), inset 0 0 30px rgba(59, 130, 246, 0.1);
        backdrop-filter: blur(10px);
    }

    .brand-link {
        background: rgba(0,0,0,0.5) !important;
        border-bottom: 3px solid var(--primary) !important;
        padding: 28px 15px !important;
        text-align: center;
    }

    .brand-link .logo-text h2 {
        font-size: 34px;
        font-weight: 900;
        color: #fff;
        letter-spacing: 2px;
        text-shadow: 
            0 0 8px var(--primary),
            0 0 16px var(--primary),
            0 0 28px var(--primary),
            0 0 40px var(--primary-light);
        transition: 0.4s ease-in-out;
    }

    .brand-link .logo-text h2 span {
        color: #93c5fd;
        text-shadow: 
            0 0 8px #93c5fd,
            0 0 18px #08090a,
            0 0 30px #131517;
    }

    .brand-link small {
        font-size: 12px;
        color: #b9d8ff;
        letter-spacing: 3px;
        text-shadow: 
            0 0 6px var(--primary),
            0 0 14px var(--primary);
    }

    .brand-link:hover .logo-text h2,
    .brand-link:hover .logo-text h2 span,
    .brand-link:hover .logo-text small {
        text-shadow:
            0 0 12px var(--primary-light),
            0 0 24px var(--primary-light),
            0 0 45px var(--primary-light),
            0 0 70px var(--primary-light);
        transform: scale(1.03);
    }

    /* Estilo para el nombre del usuario en navbar */
    .user-info {
        color: var(--primary-light) !important;
        font-weight: 600;
        text-shadow: 0 0 8px var(--primary-glow);
        padding: 0.5rem 1rem;
        border-radius: 10px;
        background: rgba(59, 130, 246, 0.08);
        transition: all 0.3s;
    }

    .user-info:hover {
        background: rgba(59, 130, 246, 0.18);
        text-shadow: 0 0 15px var(--primary-glow-strong);
    }

    /* ====================== LOGO CIRCULAR PROFESIONAL ====================== */
    .logo-container {
        text-align: center;
        margin: 4rem 0 2rem;
    }

    .logo-circular {
        width: 270px;
        height: 270px;
        object-fit: contain;
        border-radius: 50%;
        padding: 18px;
        background: rgba(10, 22, 51, 0.95);
        border: 6px solid var(--primary);
        box-shadow: 
            0 0 40px var(--primary-glow),
            0 12px 30px rgba(0, 0, 0, 0.4);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .logo-circular:hover {
        transform: translateY(-8px) scale(1.04);
        border-color: var(--primary-light);
        box-shadow: 
            0 0 70px var(--primary-glow-strong),
            0 20px 50px rgba(0, 0, 0, 0.5);
    }

    /* ====================== ÍCONOS SOCIALES ====================== */
    .top-social-icons {
        display: flex;
        gap: 14px;
        align-items: center;
    }

    .top-social-icons a {
        color: #a0c4ff;
        font-size: 1.35rem;
        transition: all 0.3s ease;
        opacity: 0.9;
    }

    .top-social-icons a:hover {
        color: var(--primary);
        transform: translateY(-3px);
        opacity: 1;
        text-shadow: 0 0 12px var(--primary-glow);
    }

    .top-social-icons a:nth-child(1):hover { color: #1877f2; }
    .top-social-icons a:nth-child(2):hover { color: #0088cc; }
    .top-social-icons a:nth-child(3):hover { color: #ff0000; }
    .top-social-icons a:nth-child(4):hover { color: #e4405f; }
    .top-social-icons a:nth-child(5):hover { color: #0a66c2; }
    .top-social-icons a:nth-child(6):hover { color: #1da1f2; }

    /* ====================== OTROS ESTILOS QUE TENÍAS ====================== */
    .nav-sidebar .nav-link {
        color: var(--text-light) !important;
        background: rgba(255,255,255,0.05) !important;
        border-radius: 14px;
        margin: 8px 16px;
        padding: 16px 22px !important;
        transition: all 0.45s cubic-bezier(0.4, 0, 0.2, 1);
        border-left: 4px solid transparent;
        position: relative;
        overflow: hidden;
        backdrop-filter: blur(8px);
    }

    .nav-sidebar .nav-link::before {
        content: '';
        position: absolute;
        top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(59,130,246,0.4), transparent);
        transition: 0.8s;
    }

    .nav-sidebar .nav-link:hover::before,
    .nav-sidebar .nav-link.active::before { left: 100%; }

    .nav-sidebar .nav-link:hover,
    .nav-sidebar .nav-link.active {
        background: var(--primary) !important;
        color: #fff !important;
        font-weight: 700;
        transform: translateX(14px) scale(1.02);
        border-left: 5px solid #ffffff;
        box-shadow: 0 0 35px var(--primary-glow), 0 10px 25px rgba(0,0,0,0.3);
    }

    .nav-link.active {
        background: linear-gradient(90deg, var(--primary), var(--primary-hover)) !important;
        box-shadow: 0 0 50px var(--primary-glow-strong), 0 15px 35px rgba(59,130,246,0.3) !important;
        transform: translateX(18px) scale(1.04);
    }

    .nav-sidebar .nav-link i {
        color: var(--primary-light);
        transition: all 0.4s;
        width: 38px;
        text-align: center;
    }

    .nav-sidebar .nav-link:hover i,
    .nav-sidebar .nav-link.active i {
        color: #fff;
        text-shadow: 0 0 15px white;
    }

    .content-wrapper { background: transparent !important; }

    .card {
        background: rgba(12, 26, 61, 0.55);
        backdrop-filter: blur(20px);
        border: 2px solid var(--primary);
        border-radius: 24px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.4), 0 0 40px var(--primary-glow);
        overflow: hidden;
        transition: all 0.4s;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 30px 80px rgba(0,0,0,0.5), 0 0 60px var(--primary-glow-strong);
    }

    .form-control, .input-group-text {
        background: rgba(255,255,255,0.08);
        border: 1.5px solid var(--primary);
        color: white;
        border-radius: 14px;
        transition: all 0.3s;
    }

    .form-control:focus {
        background: rgba(255,255,255,0.15);
        border-color: var(--primary-light);
        box-shadow: 0 0 30px var(--primary-glow);
        transform: scale(1.02);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary), var(--primary-hover));
        border: none;
        font-weight: 800;
        padding: 16px 60px;
        border-radius: 50px;
        box-shadow: 0 10px 30px var(--primary-glow);
        transition: all 0.4s ease;
        letter-spacing: 1px;
        position: relative;
        overflow: hidden;
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-8px) scale(1.05);
        box-shadow: 0 20px 50px var(--primary-glow-strong);
    }
  </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button">
            <i class="fas fa-bars"></i>
          </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
          <a href="#" class="nav-link">Inicio</a>
        </li>

        <!-- === SOLO NOMBRE DEL USUARIO === -->
        <li class="nav-item d-none d-sm-inline-block">
          <?php if (isset($_SESSION['nombre'])): 
              $nombre = htmlspecialchars($_SESSION['nombre'], ENT_QUOTES, 'UTF-8');
          ?>
            <span class="user-info">
              <?= $nombre ?>
            </span>
          <?php else: ?>
            <span class="user-info text-warning">
              Invitado
            </span>
          <?php endif; ?>
        </li>
      </ul>

      <div class="top-social-icons ml-auto">
        <a href="https://facebook.com" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="https://t.me" target="_blank" title="Telegram"><i class="fab fa-telegram-plane"></i></a>
        <a href="https://youtube.com" target="_blank" title="YouTube"><i class="fab fa-youtube"></i></a>
        <a href="https://instagram.com" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="https://linkedin.com" target="_blank" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
        <a href="https://x.com" target="_blank" title="X / Twitter"><i class="fab fa-twitter"></i></a>
      </div>

      <ul class="navbar-nav ml-3">
        <li class="nav-item">
          <a class="nav-link" data-widget="fullscreen" href="#" role="button"><i class="fas fa-expand-arrows-alt"></i></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php" role="button"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        </li>
      </ul>
    </nav>

    <!-- El resto del código (sidebar, content, footer, scripts) se mantiene exactamente igual -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <a href="#" class="brand-link d-flex flex-column align-items-center justify-content-center">
        <div class="logo-text text-center">
          <h2>Neon<span>Tech</span></h2>
          <small>Innovación y Tecnología</small>
        </div>
      </a>

      <div class="sidebar">
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <li class="nav-item"><a href="configuracion.php" class="nav-link"><i class="nav-icon fas fa-cog"></i><p>Configuración</p></a></li>
            <li class="nav-item"><a href="prueba2.html" class="nav-link"><i class="nav-icon fas fa-tags"></i><p>Categoria</p></a></li>
            <li class="nav-item"><a href="compra.php" class="nav-link"><i class="nav-icon fas fa-tasks"></i><p>Compras</p></a></li>
            <li class="nav-item"><a href="equipo.php" class="nav-link"><i class="nav-icon fas fa-calendar-alt"></i><p>Equipo</p></a></li>

            <li class="nav-item has-treeview">
              <a href="administrador.php" class="nav-link"><i class="nav-icon fas fa-user-shield"></i><p>Roles<i class="fas fa-angle-left right"></i></p></a>
              <ul class="nav nav-treeview">
                <li class="nav-item"><a href="administrador.php" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Administrador</p></a></li>
                <li class="nav-item"><a href="vendedor.php" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Vendedor</p></a></li>
                <li class="nav-item"><a href="clientes.php" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Clientes</p></a></li>
                <li class="nav-item"><a href="analista.php" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Analista</p></a></li>
                <li class="nav-item"><a href="soporte.php" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Soporte</p></a></li>
              </ul>
            </li>

            <li class="nav-item has-treeview">
              <a href="#" class="nav-link"><i class="nav-icon fas fa-users-cog"></i><p>Usuarios<i class="fas fa-angle-left right"></i></p></a>
              <ul class="nav nav-treeview">
                <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Gestión</p></a></li>
                <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Soporte técnico</p></a></li>
                <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Administrativos</p></a></li>
              </ul>
            </li>

            <li class="nav-item"><a href="venta.php" class="nav-link"><i class="nav-icon fas fa-chalkboard-teacher"></i><p>Ventas</p></a></li>
            <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon fas fa-file-alt"></i><p>Reportes</p></a></li>
          </ul>
        </nav>
      </div>
    </aside>

  
<div class="content-wrapper">
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6"></div>
          </div>
        </div>
      </div>

      <section class="content">
        <div class="container-fluid text-center">
          <h1><b>Bienvenido a NeonTech</b></h1>
          <div class="logo-container">
            <img src="logo2.jpg" alt="NeonTech" class="logo-circular">
          </div>
        </div>
      </section>
    </div>

    <footer class="main-footer text-center">
      <strong>Copyright © 2025 
        <a href="#">Politécnico Reverendo Andrés Amengual Fe y Alegría</a>.
      </strong> Todos los derechos reservados.<br>
      <em>P. José María Vélaz. "Pensando en los que vendrán."</em>
    </footer>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>