<?php
// Protección: SOLO ADMINISTRADORES pueden acceder
require_once 'auth.php';

// Iniciar sesión si no está iniciada (necesario para CSRF y usuario logueado)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Generar token CSRF único por sesión
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

// --- 1. CONFIGURACIÓN Y CONEXIÓN ---
$servidor = "localhost";
$user = "root";
$clave = "";
$basedato = "computo";

$conn = @mysqli_connect($servidor, $user, $clave, $basedato);
$conn_status = true;
$mensaje = "";
$clase_mensaje = "";
$activo_menu = 'usuarios'; 

if (!$conn) {
    $conn_status = false;
    $mensaje = "Error de Conexión a la Base de Datos: " . mysqli_connect_error();
    $clase_mensaje = "alert-danger";
} else {
    $conn->set_charset("utf8mb4");
}

date_default_timezone_set('America/Santo_Domingo'); 

// --- DESACTIVAR ADMINISTRADOR (SOFT DELETE) ---
if (isset($_POST['desactivar'])) {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $mensaje = "Error de seguridad: Token inválido. Intenta de nuevo.";
        $clase_mensaje = "alert-danger";
    } else {
        $idusuario_desactivar = $_POST['idusuario_desactivar'] ?? 0;

        if ($idusuario_desactivar > 0) {
            if ($idusuario_desactivar == $_SESSION['usuario_id']) {
                $mensaje = "No puedes desactivar tu propia cuenta.";
                $clase_mensaje = "alert-warning";
            } else {
                $update_stmt = $conn->prepare("UPDATE usuarios SET estado = 'inactivo' WHERE idusuario = ? AND idrol = 1");
                $update_stmt->bind_param("i", $idusuario_desactivar);

                if ($update_stmt->execute()) {
                    $mensaje = "Administrador desactivado con éxito (estado cambiado a inactivo).";
                    $clase_mensaje = "alert-success";
                } else {
                    $mensaje = "Error al desactivar: " . $update_stmt->error;
                    $clase_mensaje = "alert-danger";
                }
                $update_stmt->close();
            }
        }
    }
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// --- 2. LÓGICA DE REGISTRO ---
if ($conn_status && isset($_POST['registrar'])) {
    
    $idrol      = 1; 
    $nombre     = trim($_POST['nombre'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $contrasena = trim($_POST['contrasena'] ?? '');
    $telefono   = trim($_POST['telefono'] ?? ''); 

    if (empty($nombre) || empty($email) || empty($contrasena)) {
        $mensaje = "Error: Todos los campos obligatorios deben ser completados.";
        $clase_mensaje = "alert-danger";
    } else {
        $check_stmt = $conn->prepare("SELECT email FROM usuarios WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $mensaje = "El correo <strong>" . htmlspecialchars($email) . "</strong> ya está registrado.";
            $clase_mensaje = "alert-danger";
        } else {
            $insert_stmt = $conn->prepare("
                INSERT INTO usuarios 
                (idrol, nombre, email, contrasena, telefono, fecha_registro, estado) 
                VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP, 'activo')
            ");
            $insert_stmt->bind_param("issss", $idrol, $nombre, $email, $contrasena, $telefono);

            if ($insert_stmt->execute()) {
                $mensaje = "¡Administrador <strong>" . htmlspecialchars($nombre) . "</strong> registrado con éxito!";
                $clase_mensaje = "alert-success";
                $_POST = [];
            } else {
                $mensaje = "Error al registrar: " . $insert_stmt->error;
                $clase_mensaje = "alert-danger";
            }
            $insert_stmt->close();
        }
        $check_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Admin | NeonTech</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        :root {
            --primary: #0d6efd;
            --primary-hover: #0b5ed7;
            --primary-glow: rgba(13, 110, 253, 0.4);
            --secondary: #212529;
            --text-light: #f8f9fa;
            --text-muted: #adb5bd;
            --dark-bg: #0c1a3d;
            --card-bg: rgba(15, 35, 68, 0.75);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--dark-bg), #11284b) !important;
            color: var(--text-light);
        }

        .main-sidebar {
            background: linear-gradient(180deg, #1e3a5f, #11284b) !important;
            border-right: 4px solid var(--primary);
        }

        .brand-link {
            background: rgba(0,0,0,0.5) !important;
            border-bottom: 3px solid var(--primary) !important;
            padding: 28px 15px !important;
            text-align: center;
        }

        .brand-link i { font-size: 48px; color: var(--primary); }
        .brand-link .brand-text { font-weight: 900; font-size: 23px; display: block; margin-top: 8px; }
        .brand-link small { color: #a8c7fa; letter-spacing: 2px; font-size: 11px; text-transform: uppercase; }

        .nav-sidebar .nav-link {
            color: var(--text-light) !important;
            background: rgba(255,255,255,0.07) !important;
            border-radius: 12px;
            margin: 8px 14px;
            padding: 15px 20px !important;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .nav-sidebar .nav-link:hover,
        .nav-sidebar .nav-link.active {
            background: var(--primary) !important;
            color: #fff !important;
            font-weight: 700;
            transform: translateX(10px);
            border-left: 5px solid #fff;
        }

        .nav-sidebar .nav-link i { color: var(--primary); transition: all 0.3s; }
        .nav-sidebar .nav-link:hover i, .nav-sidebar .nav-link.active i { color: #fff; }

        .content-wrapper { background: transparent !important; }

        .card {
            background: var(--card-bg);
            backdrop-filter: blur(15px);
            border: 2px solid var(--primary);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(13, 110, 253, 0.2);
        }

        .header-title {
            background: var(--primary);
            color: #fff;
            padding: 35px;
            font-size: 28px;
            font-weight: 900;
            text-align: center;
            letter-spacing: 3px;
        }

        .form-control, .input-group-text {
            background: rgba(255,255,255,0.1);
            border: 1px solid var(--primary);
            color: white;
            border-radius: 12px;
        }

        .btn-primary {
            background: var(--primary);
            border: none;
            font-weight: 700;
            padding: 14px 50px;
            border-radius: 50px;
            transition: all 0.3s;
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-4px);
        }

        /* Estilos Tabla */
        .table-section {
            margin-top: 3rem;
            border-radius: 16px;
            overflow: hidden;
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(13,110,253,0.25);
        }

        .table-title {
            background: linear-gradient(90deg, var(--primary), #0056b3);
            color: white;
            padding: 1.25rem 1.5rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .table thead th {
            background: var(--primary);
            color: white;
            text-align: center;
        }

        .table tbody tr:hover { background: rgba(13, 110, 253, 0.18); }
        .table td { color: white; text-align: center; vertical-align: middle; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="index.php" class="brand-link text-center">
            <i class="fas fa-microchip fa-beat"></i>
            <span class="brand-text d-block mt-2"> NeonTech </span>
            <small>Sistema</small>
        </a>

        <div class="sidebar">
            <nav class="mt-3">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-item"><a href="configuracion.php" class="nav-link"><i class="nav-icon fas fa-cog"></i><p>Configuración</p></a></li>
                    <li class="nav-item"><a href="prueba2.html" class="nav-link"><i class="nav-icon fas fa-th-large"></i><p>Categorías</p></a></li>
                    <li class="nav-item"><a href="compra.php" class="nav-link"><i class="nav-icon fas fa-shopping-cart"></i><p>Compras</p></a></li>
                    <li class="nav-item"><a href="equipo.php" class="nav-link"><i class="nav-icon fas fa-laptop"></i><p>Equipo</p></a></li>

                    <li class="nav-item has-treeview menu-open">
                        <a href="rol.php" class="nav-link active">
                            <i class="nav-icon fas fa-user-shield"></i><p>Roles<i class="fas fa-angle-left right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="#" class="nav-link active"><i class="far fa-circle nav-icon"></i><p>Crear Rol</p></a></li>
                            <li class="nav-item"><a href="administrador.php" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Administrador</p></a></li>
                            <li class="nav-item"><a href="vendedor.php" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Vendedor</p></a></li>
                            <li class="nav-item"><a href="clientes.php" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Clientes</p></a></li>
                            <li class="nav-item"><a href="analista.php" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Analista</p></a></li>
                            <li class="nav-item"><a href="soporte.php" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Soporte</p></a></li>
                        </ul>
                    </li>

                    <li class="nav-item"><a href="venta.php" class="nav-link"><i class="nav-icon fas fa-cash-register"></i><p>Ventas</p></a></li>
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content pt-5">
            <div class="container-fluid">
                <div class="card mx-auto" style="max-width: 900px;">
                    <div class="header-title">REGISTRO DE ADMINISTRADOR</div>

                    <div class="card-body p-5">
                        <?php if (!empty($mensaje)): ?>
                            <div class="alert <?= $clase_mensaje ?> text-center p-4">
                                <?= $mensaje ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" class="mt-4">
                            <div class="row g-4">
                                <div class="col-12 text-center mb-4">
                                    <i class="fas fa-user-shield fa-3x" style="color: var(--primary);"></i>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Nombre Completo *</label>
                                    <input type="text" name="nombre" class="form-control form-control-lg" required value="<?= isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : '' ?>">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Correo Electrónico *</label>
                                    <input type="email" name="email" class="form-control" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Contraseña *</label>
                                    <input type="password" name="contrasena" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Teléfono</label>
                                    <input type="number" name="telefono" class="form-control" value="<?= isset($_POST['telefono']) ? htmlspecialchars($_POST['telefono']) : '' ?>">
                                </div>
                            </div>

                            <div class="text-center mt-5">
                                <button type="submit" name="registrar" class="btn btn-primary btn-lg px-5">
                                    <i class="fas fa-user-plus me-2"></i> REGISTRAR ADMIN
                                </button>
                                <a href="index.php" class="btn btn-outline-secondary btn-lg px-5 mt-3 mt-sm-0 ms-0 ms-sm-4">
                                    VOLVER
                                </a>
                            </div>
                        </form>

                        <?php if ($conn_status): ?>
                            <div class="table-section">
                                <h3 class="table-title">Administradores Activos</h3>
                                <?php
                                $sql = "SELECT idusuario, nombre, email, telefono, fecha_registro FROM usuarios WHERE idrol = 1 AND estado = 'activo' ORDER BY fecha_registro DESC";
                                $resultado = mysqli_query($conn, $sql);
                                if (mysqli_num_rows($resultado) > 0):
                                ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Nombre</th>
                                                    <th>Email</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $cont = 1; while ($fila = mysqli_fetch_assoc($resultado)): ?>
                                                    <tr>
                                                        <td><?= $cont++ ?></td>
                                                        <td><?= htmlspecialchars($fila['nombre']) ?></td>
                                                        <td><?= htmlspecialchars($fila['email']) ?></td>
                                                        <td>
                                                            <form method="POST" style="display:inline;" onsubmit="return confirm('¿Desactivar usuario?');">
                                                                <input type="hidden" name="idusuario_desactivar" value="<?= $fila['idusuario'] ?>">
                                                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                                                <button type="submit" name="desactivar" class="btn btn-warning btn-sm">
                                                                    <i class="fas fa-user-slash"></i> Desactivar
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="no-records">No hay administradores activos.</div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
<?php if ($conn) mysqli_close($conn); ?>