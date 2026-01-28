<?php
// --- 1. CONEXIÓN A LA BASE DE DATOS ---
$servidor = "localhost";
$user = "root";
$clave = "";
$basedato = "computo";

$conn = @mysqli_connect($servidor, $user, $clave, $basedato);
$conn_status = true;

if (!$conn) {
    // Si la conexión falla, establecemos el estado y mensaje de error.
    $conn_status = false;
    $mensaje = "Error de Conexión a la Base de Datos: " . mysqli_connect_error();
    $clase_mensaje = "error";
} else {
    // Establecer el juego de caracteres a utf8mb4
    $conn->set_charset("utf8mb4");
}

// Configurar Zona Horaria
date_default_timezone_set('America/Santo_Domingo'); 

// --- LÓGICA PARA LA FECHA EN ESPAÑOL ---
$meses = array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
$fecha_actual_espanol = date('d') . " de " . $meses[date('n') - 1] . " de " . date('Y');

// Inicialización de variables
if (!isset($mensaje)) {
    $mensaje = "";
    $clase_mensaje = "";
}

// --- 2. LÓGICA PARA GUARDAR EL ROL (USANDO SENTENCIAS PREPARADAS) ---
if ($conn_status && isset($_POST['registrar'])) { 
    
    // Recibir datos (no se necesita mysqli_real_escape_string porque usaremos sentencias preparadas)
    $nombre_rol = $_POST['nombre_rol'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    
    // SQL con placeholders (?)
    $sql = "INSERT INTO rol (nombre_rol, descripcion, fecha_creacion) VALUES (?, ?, NOW())";

    // 1. Preparar la sentencia
    if ($stmt = $conn->prepare($sql)) {
        
        // 2. Vincular parámetros ('ss' significa que ambos son strings)
        $stmt->bind_param("ss", $nombre_rol, $descripcion);
        
        // 3. Ejecutar la sentencia
        if ($stmt->execute()) {
            $mensaje = "¡Rol <strong>" . htmlspecialchars($nombre_rol) . "</strong> creado exitosamente!";
            $clase_mensaje = "success";
            
            // Limpiar variables POST para que el formulario se muestre vacío
            unset($_POST); 
        } else {
            $mensaje = "Error al ejecutar la consulta: " . $stmt->error;
            $clase_mensaje = "error";
        }
        
        // 4. Cerrar la sentencia
        $stmt->close();
    } else {
        $mensaje = "Error al preparar la consulta: " . $conn->error;
        $clase_mensaje = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Rol | NeonTech</title>

    <!-- Fuentes y librerías (AdminLTE, Font Awesome, Poppins) -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    
    <!-- Tailwind CSS CDN (para la tarjeta de contenido) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        // Configuración de colores personalizada para Tailwind
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-neon': '#0d6efd',    // El color principal azul neón
                        'primary-hover': '#0b5ed7',
                        'dark-bg': '#0c1a3d',         // Fondo oscuro principal
                        'text-light': '#f8f9fa',
                        'text-muted': '#adb5bd',
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Estilos Personalizados (Copiados de configuracion.php) -->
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
            min-height: 100vh; /* Asegura que el gradiente cubra toda la altura */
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

        /* ====================== CONTENIDO GENERAL (AdminLTE) ====================== */
        .content-wrapper { 
            background: transparent !important; 
            padding: 2rem;
        }
        .content {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 56px); /* 56px es la altura del navbar si estuviera presente, si no, usar 100vh */
        }

        /* ====================== CONTENIDO ESPECÍFICO (Tailwind Merged) ====================== */

        /* Estilo para la tarjeta principal (Glassmorphism) */
        .neon-card {
            background: rgba(15, 35, 68, 0.6);
            backdrop-filter: blur(15px); 
            border: 2px solid #0d6efd; /* Borde neón */
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
            max-width: 500px;
        }

        /* Estilo para el encabezado de la tarjeta */
        .card-header-neon {
            background: #0d6efd;
            padding: 40px 40px;
            font-weight: 900;
            letter-spacing: 2px;
            color: white;
            text-align: center;
            border-bottom: 3px solid #fff;
        }

        /* Estilo para inputs y textareas (Oscuro y Neón) */
        .form-control-neon {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid #0d6efd;
            color: white;
            border-radius: 12px;
            padding: 14px 16px; 
            transition: all 0.3s;
        }
        .form-control-neon:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: var(--primary-hover);
            color: white;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.5);
        }
        .form-control-neon::placeholder {
            color: var(--text-muted);
            opacity: 0.7;
        }
        
        /* Botón primario (Neón) */
        .btn-neon {
            background: #0d6efd;
            border: none;
            font-weight: 700;
            padding: 18px;
            border-radius: 12px;
            font-size: 1.2rem;
            transition: all 0.3s;
            color: white;
        }
        .btn-neon:hover {
            background: var(--primary-hover);
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(13, 110, 253, 0.4);
        }

        /* Estilo para el cuadro de información de fecha */
        .info-neon {
            background: rgba(13, 110, 253, 0.1); /* Tono azul sutil */
            color: #8ac0ff; /* Texto azul claro */
            padding: 18px 20px;
            border-radius: 14px; 
            text-align: center; 
            font-size: 1rem;
            border: 2px solid rgba(13, 110, 253, 0.4); /* Borde azul neón */
            margin-bottom: 30px;
        }

        /* Estilos para mensajes de PHP (Mantener el esquema de color legible) */
        .mensaje-box {
            padding: 15px; border-radius: 10px; text-align: center; font-weight: 600;
            margin-bottom: 20px;
        }
        .success { background-color: #007044; color: #d1e7dd; border: 1px solid #005634; }
        .error { background-color: #8a1f28; color: #f8d7da; border: 1px solid #6c1c23; }
        
        /* Asegurar que las etiquetas sean visibles en el fondo oscuro */
        label { color: #ffffff; font-weight: 700; } 
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">
    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="index.php" class="brand-link text-center">
            <i class="fas fa-microchip fa-bounce"></i>
            <span class="brand-text d-block mt-2"> NeonTech </span>
            <small>Inventario V1</small>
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
                    <li class="nav-item">
                        <a href="compra.php" class="nav-link">
                            <i class="nav-icon fas fa-shopping-cart"></i><p>Compras</p>
                        </a>
                    </li>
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

    <!-- Contenido Principal -->
    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid flex justify-center items-center py-5">
                <div class="w-full max-w-xl mx-auto neon-card">
                    <div class="card-header-neon">
                        <h1 class="text-3xl sm:text-4xl">GESTIÓN DE ROLES</h1>
                        <p class="text-lg font-normal">Crear Nuevo Rol de Usuario</p>
                    </div>

                    <div class="p-8 sm:p-10">
                        
                        <?php if ($conn_status === false): ?>
                            <div class="mensaje-box error">
                                <strong>¡ATENCIÓN!</strong> <?php echo $mensaje; ?>
                            </div>
                        <?php elseif (!empty($mensaje)): ?>
                            <div class="mensaje-box <?php echo $clase_mensaje; ?>">
                                <?php echo $mensaje; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST"> 
                            <div class="mb-5">
                                <label for="nombre_rol">Nombre del Rol</label>
                                <input type="text" name="nombre_rol" id="nombre_rol" required maxlength="50" 
                                        placeholder="Ej: Administrador, Desarrollador, Supervisor"
                                        class="w-full form-control-neon mb-0"
                                        value="<?php echo isset($_POST['nombre_rol']) ? htmlspecialchars($_POST['nombre_rol']) : ''; ?>">
                            </div>

                            <div class="mb-5">
                                <label for="descripcion">Descripción</label>
                                <textarea name="descripcion" id="descripcion" 
                                        placeholder="Opcional: Define los permisos y funciones de este rol..."
                                        class="w-full form-control-neon mb-0 min-h-[130px]"><?php echo isset($_POST['descripcion']) ? htmlspecialchars($_POST['descripcion']) : ''; ?></textarea>
                            </div>

                            <div class="info-neon mb-8">
                                Fecha de registro: <strong><?php echo $fecha_actual_espanol; ?></strong><br>
                                <small class="text-xs opacity-75">El campo `idrol` y la hora se asignan automáticamente.</small>
                            </div>

                            <button type="submit" name="registrar" class="btn-neon w-full" 
                                <?php echo $conn_status ? '' : 'disabled title="Conexión a la DB fallida"'; ?>>
                                <svg class="w-6 h-6 inline-block mr-2 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h-3m3 0h3m-6 4h2a2 2 0 002-2v-4a2 2 0 00-2-2h-2m4 5v-5a2 2 0 00-2-2H8a2 2 0 00-2 2v5a2 2 0 002 2h2m4 0h-4"></path></svg>
                                CREAR ROL
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Scripts de AdminLTE -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>