<?php
// --- 1. CONFIGURACIÓN Y CONEXIÓN A LA BASE DE DATOS ---
$servidor = "localhost";
$user = "root";
$clave = "";
$basedato = "computo";

// Intento de conexión
$conn = @mysqli_connect($servidor, $user, $clave, $basedato);
$conn_status = true;
$mensaje = "";
$clase_mensaje = "";
$activo_menu = 'usuarios'; // Mantener 'Usuarios' activo en el sidebar, ya que es gestión de personal

if (!$conn) {
    $conn_status = false;
    $mensaje = "Error de Conexión a la Base de Datos: " . mysqli_connect_error();
    $clase_mensaje = "alert-danger";
} else {
    $conn->set_charset("utf8mb4");
}

// Configurar Zona Horaria y obtener fecha actual
date_default_timezone_set('America/Santo_Domingo'); 
$fecha_actual_espanol = date('d/m/Y H:i:s'); 

// --- 2. LÓGICA PARA REGISTRAR ANALISTA (Si la conexión es exitosa) ---
if ($conn_status && isset($_POST['registrar'])) {
    
    // Procesa la inserción
    $idrol      = 4; // Rol fijo para ANALISTA
    $nombre     = mysqli_real_escape_string($conn, $_POST['nombre']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    // Nota: En un entorno de producción, la contraseña debe ser HASHADA, no almacenada en texto plano.
    $contrasena = mysqli_real_escape_string($conn, $_POST['contrasena']); 
    $telefono   = $_POST['telefono']; 
    // Usamos el campo 'departamento' para la interfaz y lo almacenamos en la columna 'direccion' de la tabla,
    // asumiendo que esta columna puede guardar información adicional para roles internos.

    // Validación mínima
    if (empty($nombre) || empty($email) || empty($contrasena)) {
        $mensaje = "Error: Todos los campos obligatorios (*) son requeridos.";
        $clase_mensaje = "alert-danger";
    } else {
        // SQL para insertar al Analista
        $sql_insert = "INSERT INTO usuarios 
                       (idrol, nombre, email, contrasena, telefono,  fecha_registro,estado) 
                       VALUES 
                       ('$idrol', '$nombre', '$email', '$contrasena', '$telefono', CURRENT_TIMESTAMP, 'activo')";

        if (mysqli_query($conn, $sql_insert)) {
            $mensaje = "¡Analista <strong>'$nombre'</strong> registrado con éxito!";
            $clase_mensaje = "alert-success";
            // Limpiar variables de POST para que el formulario se vea vacío tras el éxito
            unset($_POST); 
        } else {
            $mensaje = "Error al registrar el Analista: " . mysqli_error($conn);
            $clase_mensaje = "alert-danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Analista | NeonTech</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        /* Estilos CSS adaptados de cliente.php y centralizados para una mejor gestión visual */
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

        /* Activo de submenú */
        .nav-sidebar .nav-treeview .nav-link.active {
            background: rgba(255,255,255,0.1) !important; 
            color: var(--primary) !important; 
            font-weight: 600;
            transform: none;
            border-left: 2px solid var(--primary);
        }
        .nav-sidebar .nav-treeview .nav-link.active i {
             color: var(--primary) !important;
        }

        .nav-sidebar .nav-link i {
            color: var(--primary);
            transition: all 0.3s;
        }
        .nav-sidebar .nav-link:hover i,
        .nav-sidebar .nav-link.active i { 
            color: #fff; 
        }
        .menu-open > a {
            background: rgba(0,0,0,0.3) !important; 
        }


        /* ====================== CONTENIDO (Card Principal) ====================== */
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
        
        /* Inputs y Selects */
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

        /* Botones */
        .btn-primary {
            background: var(--primary);
            border: none;
            font-weight: 700;
            padding: 10px 40px; /* Tamaño más pequeño para el botón primario */
            border-radius: 50px;
            transition: all 0.3s;
            color: white;
            width: 100%; /* Ocupa todo el ancho en móvil */
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-4px);
        }

        .btn-outline-secondary {
            border: 2px solid var(--primary);
            color: var(--primary);
            border-radius: 50px;
            padding: 10px 40px; /* Consistente con el primary */
            font-weight: 600;
            width: 100%; /* Ocupa todo el ancho en móvil */
        }

        .btn-outline-secondary:hover {
            background: var(--primary);
            color: #fff;
        }
        
        /* Clase para mantener el tamaño grande original en el botón VOLVER */
        .btn-custom-large {
            padding: 14px 50px !important;
        }

        /* Para el layout de botones */
        .button-group-vertical > * {
            margin-bottom: 1rem !important; /* Espacio entre botones */
        }
        @media (min-width: 576px) {
            .button-group-desktop {
                display: flex;
                justify-content: center;
                gap: 1.5rem; /* Espacio entre botones en desktop */
            }
            .button-group-desktop > * {
                width: auto; /* Ancho automático en desktop */
                margin-bottom: 0 !important;
            }
        }


        /* Mensajes de Alerta */
        .alert-success, .alert-danger {
            border-radius: 15px;
            font-weight: 600;
            padding: 1.5rem;
            text-align: center;
        }
        
        .alert-success { background-color: rgba(40, 167, 69, 0.2); color: #28a745; }
        .alert-danger { background-color: rgba(220, 53, 69, 0.2); color: #dc3545; }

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
                    <!-- Ejemplo de menú (mantenido igual que el original) -->
                    <li class="nav-item"><a href="configuracion.php" class="nav-link"><i class="nav-icon fas fa-cog"></i><p>Configuración</p></a></li>
                    <li class="nav-item"><a href="prueba2.html" class="nav-link"><i class="nav-icon fas fa-th-large"></i><p>Categorías</p></a></li>
                    <li class="nav-item"><a href="compra.php" class="nav-link"><i class="nav-icon fas fa-shopping-cart"></i><p>Compras</p></a></li>
                    <li class="nav-item"><a href="equipo.php" class="nav-link"><i class="nav-icon fas fa-laptop"></i><p>Equipo</p></a></li>

                     <li class="nav-item has-treeview menu-open"> <!-- Abrir el menú de Roles -->
                        <a href="rol.php" class="nav-link active"> <!-- Rol activo -->
                            <i class="nav-icon fas fa-user-shield"></i><p>Roles<i class="fas fa-angle-left right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="#" class="nav-link active">
                                    <i class="far fa-circle nav-icon"></i><p>Crear Rol</p>
                                </a>
                            </li>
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

    <div class="content-wrapper">
        <section class="content pt-5">
            <div class="container-fluid">
                <div class="card mx-auto" style="max-width: 600px;">
                    <div class="header-title" style="font-size: 28px; padding: 25px;">
                        REGISTRO DE ANALISTA
                    </div>

                    <div class="card-body p-5">

                        <?php if (!empty($mensaje)): ?>
                            <div class="alert <?php echo $clase_mensaje; ?> text-center p-4">
                                <?php if ($clase_mensaje == "alert-success"): ?>
                                    <i class='fas fa-check-circle fa-2x mb-2'></i><br>
                                <?php else: ?>
                                    <i class='fas fa-exclamation-triangle fa-2x mb-2'></i><br>
                                <?php endif; ?>
                                <?php echo $mensaje; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" class="mt-4">
                            <div class="row g-4">
                                
                                <div class="col-12 text-center mb-4">
                                    <!-- Icono modificado para reflejar un rol de analista -->
                                    <i class="fas fa-magnifying-glass-chart fa-3x" style="color: var(--primary);"></i> 
                                </div>
                                
                                <div class="col-12 mb-3">
                                    <label for="nombre" class="form-label">Nombre Completo *</label>
                                    <input type="text" name="nombre" id="nombre" class="form-control form-control-lg" placeholder="Luis Análisis" required 
                                        value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>">
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="email" class="form-label">Correo Electrónico *</label>
                                    <input type="email" name="email" id="email" class="form-control" placeholder="analista@ejemplo.com" required
                                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="contrasena" class="form-label">Contraseña *</label>
                                    <input type="password" name="contrasena" id="contrasena" class="form-control" placeholder="********" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="telefono" class="form-label">Teléfono</label>
                                    <input type="number" name="telefono" id="telefono" class="form-control" placeholder="8095551234"
                                        value="<?php echo isset($_POST['telefono']) ? htmlspecialchars($_POST['telefono']) : ''; ?>">
                                </div>
                                
                               
                                
                                <div class="col-12 mt-2">
                                    <!-- Valor del rol fijo en 4 -->
                                    <input type="hidden" name="idrol" value="4">
                                    <p class="text-sm text-muted">Rol asignado: <strong style="color: var(--primary);">Analista</strong></p>
                                </div>

                            </div>

                            <!-- GRUPO DE BOTONES -->
                            <div class="text-center mt-5 button-group-desktop button-group-vertical">
                                <button type="submit" name="registrar" class="btn btn-primary">
                                    <i class="fas fa-chart-line me-2"></i> REGISTRAR ANALISTA
                                </button>
                                <!-- El botón VOLVER mantiene el tamaño grande original -->
                                <a href="index.php" class="btn btn-outline-secondary btn-custom-large">
                                    VOLVER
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