<?php
$servidor = "localhost";
$user = "root";
$clave = "";
$basedato = "computo";

$conn = mysqli_connect($servidor, $user, $clave, $basedato);
$conn->set_charset("utf8mb4");

if (!$conn) {
    die("Conexión fallida: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración | NeonTech</title>

    <!-- Fuentes y librerías -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        :root {
            --primary: #0d6efd;
            --primary-hover: #0b5ed7;
            --secondary: #212529;
            --text-light: #f8f9fa;
            --text-muted: #adb5bd;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0c1a3d, #11284b) !important;
            color: var(--text-light);
        }

        /* ====================== SIDEBAR ====================== */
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

        .brand-link i {
            font-size: 48px;
            color: var(--primary);
        }

        .brand-link .brand-text {
            font-weight: 900;
            font-size: 23px;
            display: block;
            margin-top: 8px;
        }

        .brand-link small {
            color: #a8c7fa;
            letter-spacing: 2px;
            font-size: 11px;
            text-transform: uppercase;
        }

        /* Menú */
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

        .nav-link.active {
            background: var(--primary) !important;
            transform: translateX(12px);
        }

        .nav-sidebar .nav-link i {
            color: var(--primary);
            transition: all 0.3s;
        }
        .nav-sidebar .nav-link:hover i,
        .nav-sidebar .nav-link.active i { 
            color: #fff; 
        }

        /* ====================== CONTENIDO ====================== */
        .content-wrapper { 
            background: transparent !important; 
        }

        .card {
            background: rgba(15, 35, 68, 0.6);
            backdrop-filter: blur(15px);
            border: 2px solid var(--primary);
            border-radius: 20px;
            overflow: hidden;
        }

        .header-title {
            background: var(--primary);
            color: #fff;
            padding: 35px;
            font-size: 38px;
            font-weight: 900;
            text-align: center;
            letter-spacing: 3px;
        }

        .form-label {
            color: var(--text-light);
            font-weight: 600;
        }

        .form-control, .input-group-text {
            background: rgba(255,255,255,0.1);
            border: 1px solid var(--primary);
            color: white;
            border-radius: 12px;
        }

        .form-control:focus {
            background: rgba(255,255,255,0.2);
            border-color: var(--primary-hover);
            color: white;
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

        .btn-outline-secondary {
            border: 2px solid var(--primary);
            color: var(--primary);
            border-radius: 50px;
            padding: 14px 50px;
            font-weight: 600;
        }

        .btn-outline-secondary:hover {
            background: var(--primary);
            color: #fff;
        }

        .alert-success, .alert-danger {
            border-radius: 15px;
            font-weight: 600;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="index.php" class="brand-link text-center">
            <!-- ENGRANAJE DE CONFIGURACIÓN EN LUGAR DE LA CASA -->
            <i class="fas fa-cogs fa-beat"></i>
            <span class="brand-text d-block mt-2"> NeonTech </span>
            <small>Configuración</small>
        </a>

        <div class="sidebar">
            <nav class="mt-3">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-item">
                        <a href="configuracion.php" class="nav-link active">
                            <i class="nav-icon fas fa-cog"></i><p>Configuración</p>
                        </a>
                    </li>
                    <li class="nav-item"><a href="prueba2.html" class="nav-link"><i class="nav-icon fas fa-th-large"></i><p>Categorías</p></a></li>
                    <li class="nav-item"><a href="compra.php" class="nav-link"><i class="nav-icon fas fa-shopping-cart"></i><p>Compras</p></a></li>
                    <li class="nav-item"><a href="equipo.php" class="nav-link"><i class="nav-icon fas fa-laptop"></i><p>Equipo</p></a></li>

                    <li class="nav-item has-treeview">
                        <a href="rol.php" class="nav-link"><i class="nav-icon fas fa-user-shield"></i><p>Roles<i class="fas fa-angle-left right"></i></p></a>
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

                    <li class="nav-item"><a href="venta.php" class="nav-link"><i class="nav-icon fas fa-cash-register"></i><p>Ventas</p></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon fas fa-chart-bar"></i><p>Reportes</p></a></li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Contenido Principal -->
    <div class="content-wrapper">
        <section class="content pt-5">
            <div class="container-fluid">
                <div class="card mx-auto" style="max-width: 1000px;">
                    <div class="header-title">
                        CONFIGURACIÓN NEONTECH
                    </div>

                    <div class="card-body p-5">

                        <?php if (isset($_POST['registrar'])): 
                            $nombre     = mysqli_real_escape_string($conn, $_POST['nombre']);
                            $direccion  = mysqli_real_escape_string($conn, $_POST['direccion']);
                            $telefono   = $_POST['telefono'] ?? '';
                            $email      = mysqli_real_escape_string($conn, $_POST['email']);
                            $sitioweb   = mysqli_real_escape_string($conn, $_POST['web']);

                            $sql = "INSERT INTO configuracion (nombre, direccion, telefono, email, sitioweb, creado) 
                                    VALUES ('$nombre', '$direccion', '$telefono', '$email', '$sitioweb', NOW())";

                            if (mysqli_query($conn, $sql)) {
                                echo "<div class='alert alert-success text-center p-4'><i class='fas fa-check-circle fa-2x'></i><br>¡Configuración guardada exitosamente!</div>";
                            } else {
                                echo "<div class='alert alert-danger text-center p-4'>Error: " . mysqli_error($conn) . "</div>";
                            }
                        endif; ?>

                        <form method="POST" class="mt-4">
                            <div class="row g-4">
                                <div class="col-12">
                                    <label class="form-label">Nombre del Centro</label>
                                    <input type="text" name="nombre" class="form-control form-control-lg" placeholder="Centro de Salud Fe y Alegría" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Teléfono</label>
                                    <input type="text" name="telefono" class="form-control" placeholder="+1 809-555-1234">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" placeholder="contacto@centro.com">
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Dirección</label>
                                    <textarea name="direccion" class="form-control" rows="3" placeholder="Av. Independencia #123, Santo Domingo"></textarea>
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label">Sitio Web</label>
                                    <div class="input-group">
                                        <span class="input-group-text">https://</span>
                                        <input type="text" name="web" class="form-control" placeholder="www.tucentro.com">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Logo del Centro</label>
                                    <input type="file" name="logo" class="form-control">
                                    <small class="text-muted">Formatos: PNG, JPG (máx. 2MB)</small>
                                </div>
                            </div>

                            <div class="text-center mt-5">
                                <button type="submit" name="registrar" class="btn btn-primary btn-lg px-5">
                                    GUARDAR CONFIGURACIÓN
                                </button>
                                <a href="index.php" class="btn btn-outline-secondary btn-lg px-5 ms-4">
                                    VOLVER AL INICIO
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>