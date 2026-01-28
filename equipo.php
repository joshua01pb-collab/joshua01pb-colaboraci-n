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

if (!$conn) {
    $conn_status = false;
    $mensaje = "Error de Conexión a la Base de Datos: " . mysqli_connect_error();
    $clase_mensaje = "alert-danger";
} else {
    $conn->set_charset("utf8mb4");
}

// Configurar Zona Horaria y obtener fecha actual (Dominicana, si aplica)
date_default_timezone_set('America/Santo_Domingo'); 
$fecha_actual_espanol = date('d/m/Y H:i:s'); 

// --- 2. LÓGICA PARA GUARDAR EL EQUIPO (Si la conexión es exitosa) ---
if ($conn_status && isset($_POST['registrar'])) {
    
    // Recibir y limpiar/escapar los datos del formulario
    $nombre_equipo = mysqli_real_escape_string($conn, $_POST['nombre']); 
    $idcategoria   = mysqli_real_escape_string($conn, $_POST['idcategoria']);
    $descripcion   = mysqli_real_escape_string($conn, $_POST['descripcion']);
    
    // Convertir y escapar números para asegurar tipo de dato correcto
    $precio = (float)$_POST['precio']; // Permitir float para precios
    $stock  = (int)$_POST['stock'];    // Asegurar que sea entero
    
    // Validación de campos obligatorios
    if (empty($nombre_equipo) || empty($idcategoria) || $precio === 0.0 || $stock < 0) {
        $mensaje = "Error: Los campos Nombre del Equipo, ID Categoría, Precio y Stock son obligatorios y deben ser válidos.";
        $clase_mensaje = "alert-danger";
    } else {
        // Consulta SQL para insertar en la tabla 'equipo'
        $sql = "INSERT INTO equipo (idcategoria, nombre, descripcion, precio, stock, fecha_registro) 
                VALUES ('$idcategoria', '$nombre_equipo', '$descripcion', '$precio', '$stock', NOW())";

        if (mysqli_query($conn, $sql)) {
            $nuevo_id = mysqli_insert_id($conn);
            $mensaje = "¡Equipo <strong>'$nombre_equipo'</strong> registrado con éxito! ID asignado: " . $nuevo_id;
            $clase_mensaje = "alert-success";
            // Limpiar variables de POST para que el formulario se vea vacío tras el éxito
            unset($_POST); 
        } else {
            $mensaje = "Error al registrar el equipo: " . mysqli_error($conn);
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
    <title>Registro de Equipo | NeonTech</title>

    <!-- Fuentes y librerías (Manteniendo la estructura original) -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        /* CSS completo del archivo configuracion.php */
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

        /* Asegurar que los inputs y selects se vean bien */
        .form-control, .input-group-text, .form-select {
            background: rgba(255,255,255,0.1);
            border: 1px solid var(--primary);
            color: white;
            border-radius: 12px;
        }
        
        .form-select {
            /* Asegura que el color de fondo y texto se mantenga en selects */
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23f8f9fa' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px 12px;
        }
        .form-control:focus, .form-select:focus {
            background: rgba(255,255,255,0.2);
            border-color: var(--primary-hover);
            color: white;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        
        /* Asegurar que el texto dentro del select sea blanco */
        .form-control option {
            background: #11284b; /* Fondo oscuro para las opciones */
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
            padding: 1.5rem;
            text-align: center;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="index.php" class="brand-link text-center">
            <i class="fas fa-microchip fa-beat"></i> <!-- Cambié el icono a microchip, más apropiado para equipo/tech -->
            <span class="brand-text d-block mt-2"> NeonTech </span>
            <small>Equipos</small>
        </a>

        <div class="sidebar">
            <nav class="mt-3">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-item">
                        <a href="configuracion.php" class="nav-link">
                            <i class="nav-icon fas fa-cog"></i><p>Configuración</p>
                        </a>
                    </li>
                    <li class="nav-item"><a href="prueba2.html" class="nav-link"><i class="nav-icon fas fa-th-large"></i><p>Categorías</p></a></li>
                    <li class="nav-item"><a href="compra.php" class="nav-link"><i class="nav-icon fas fa-shopping-cart"></i><p>Compras</p></a></li>
                    <!-- Elemento activo actualizado a "Equipo" -->
                    <li class="nav-item">
                        <a href="equipo.php" class="nav-link active">
                            <i class="nav-icon fas fa-laptop"></i><p>Equipo</p>
                        </a>
                    </li>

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
                <!-- Max-width ajustado para que se vea bien en el centro -->
                <div class="card mx-auto" style="max-width: 1000px;">
                    <div class="header-title">
                        REGISTRO DE NUEVO EQUIPO
                    </div>

                    <div class="card-body p-5">

                        <!-- MENSAJES DE ESTADO DE PHP -->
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

                        <!-- FORMULARIO DE REGISTRO DE EQUIPO -->
                        <form method="POST" class="mt-4">
                            <div class="row g-4">
                                
                                <!-- Nombre del Equipo -->
                                <div class="col-12">
                                    <label for="nombre" class="form-label">Nombre del Equipo</label>
                                    <input type="text" name="nombre" id="nombre" class="form-control form-control-lg" placeholder="Ej: Laptop Gamer Alienware M18" required 
                                        value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>">
                                </div>

                                <!-- ID Categoría -->
                                <div class="col-md-6">
                                    <label for="idcategoria" class="form-label">ID Categoría</label>
                                    <input type="number" name="idcategoria" id="idcategoria" class="form-control" placeholder="Ej: 1" required min="1"
                                        value="<?php echo isset($_POST['idcategoria']) ? htmlspecialchars($_POST['idcategoria']) : ''; ?>">
                                    <small class="text-muted">ID de la tabla 'categoria'.</small>
                                </div>
                                
                                <!-- Stock -->
                                <div class="col-md-6">
                                    <label for="stock" class="form-label">Cantidad</label>
                                    <input type="number" name="stock" id="stock" class="form-control" placeholder="Ej: 50" required min="0"
                                        value="<?php echo isset($_POST['stock']) ? htmlspecialchars($_POST['stock']) : ''; ?>">
                                </div>

                                <!-- Precio -->
                                <div class="col-12">
                                    <label for="precio" class="form-label">Precio</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" name="precio" id="precio" class="form-control form-control-lg" placeholder="1500.50" required min="0"
                                            value="<?php echo isset($_POST['precio']) ? htmlspecialchars($_POST['precio']) : ''; ?>">
                                    </div>
                                </div>

                                <!-- Descripción -->
                                <div class="col-12">
                                    <label for="descripcion" class="form-label">Descripción</label>
                                    <textarea name="descripcion" id="descripcion" class="form-control" rows="4" placeholder="Características técnicas, materiales, y otra información relevante del producto..."><?php echo isset($_POST['descripcion']) ? htmlspecialchars($_POST['descripcion']) : ''; ?></textarea>
                                </div>

                            </div>

                            <div class="text-center mt-5">
                                <p class="text-sm text-gray-400 mb-3">Fecha de Registro:<strong class="text-white"><?php echo $fecha_actual_espanol; ?></strong></p>

                                <button type="submit" name="registrar" class="btn btn-primary btn-lg px-5">
                                    <i class="fas fa-plus-circle me-2"></i> REGISTRAR EQUIPO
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

<!-- SCRIPTS DE ADMINLTE -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>