<?php
// --- 1. CONFIGURACIÓN Y CONEXIÓN A LA BASE DE DATOS ---
$servidor = "localhost";
$user = "root";
$clave = "";
$basedato = "computo";

$conn = @mysqli_connect($servidor, $user, $clave, $basedato);
$conn_status = true;

$mensaje = "";
$clase_mensaje = "";

if (!$conn) {
    $conn_status = false;
    $mensaje = "Error de Conexión: " . mysqli_connect_error();
    $clase_mensaje = "alert-danger";
} else {
    $conn->set_charset("utf8mb4");
}

date_default_timezone_set('America/Santo_Domingo'); 
$fecha_actual = date('Y-m-d'); 

// --- 2. LÓGICA DE GUARDADO DE LA VENTA ---
if ($conn_status && isset($_POST['registrar'])) {
    
    $id_usuario     = mysqli_real_escape_string($conn, trim($_POST['idusuario'] ?? ''));
    $id_equipo      = mysqli_real_escape_string($conn, trim($_POST['idequipo'] ?? ''));
    $cantidad       = (int)($_POST['cantidad'] ?? 0);
    $fecha_venta    = mysqli_real_escape_string($conn, trim($_POST['fecha_venta'] ?? ''));
    $metodo_pago    = mysqli_real_escape_string($conn, trim($_POST['metodo_pago'] ?? 'Efectivo'));
    
    // Precio limpio (acepta coma o punto)
    $precio_venta_raw = str_replace(',', '.', trim($_POST['precio_venta'] ?? '0'));
    $precio_venta   = (float)$precio_venta_raw;
    
    // ¡Calculamos el total aquí!
    $total_venta    = $cantidad * $precio_venta;

    // Validación básica mejorada
    if (empty($id_usuario) || empty($id_equipo) || $cantidad <= 0 || $precio_venta <= 0 || empty($fecha_venta)) {
        $mensaje = "Error: Completa todos los campos obligatorios correctamente.";
        $clase_mensaje = "alert-danger";
    } else {
        // INSERT con metodo_pago incluido
        $insertar = "INSERT INTO ventas 
                    (idusuario, idequipo, cantidad, fecha_venta, precio_venta, total, metodo_pago) 
             VALUES ('$id_usuario', '$id_equipo', $cantidad, '$fecha_venta', $precio_venta, $total_venta, '$metodo_pago')";

        if (mysqli_query($conn, $insertar)) {
            $mensaje = "¡Venta registrada con éxito! Pagado con $metodo_pago. Total: $" . number_format($total_venta, 2, '.', ',');
            $clase_mensaje = "alert-success";
            unset($_POST); // Limpiamos el formulario
        } else {
            $mensaje = "Error al registrar: " . mysqli_error($conn);
            $clase_mensaje = "alert-danger";
        }
    }
}

// Función auxiliar para valores del formulario
function get_post_value($key, $default = '') {
    return htmlspecialchars(trim($_POST[$key] ?? $default));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Venta | NeonTech</title>

    <!-- Fuentes y librerías (AdminLTE, Font Awesome, Poppins) -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        /* ====================== VARIABLES Y BASE (Del primer archivo) ====================== */
        :root {
            --primary: #0d6efd;
            --primary-hover: #0b5ed7;
            --secondary: #212529;
            --text-light: #f8f9fa;
            --text-muted: #adb5bd;
            /* Colores de mensaje adaptados */
            --success-bg: #004d40;
            --success-color: #a5d6a7;
            --danger-bg: #6a1b9a;
            --danger-color: #e1bee7;
        }

        body {
            font-family: 'Poppins', sans-serif;
            /* Fondo de gradiente oscuro */
            background: linear-gradient(135deg, #0c1a3d, #11284b) !important;
            color: var(--text-light);
        }

        /* ====================== SIDEBAR (Del primer archivo) ====================== */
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
            /* Estilo para el enlace activo de esta página */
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

        /* ====================== CONTENIDO (Del primer archivo) ====================== */
        .content-wrapper { 
            background: transparent !important; 
        }

        .card {
            background: rgba(15, 35, 68, 0.6);
            backdrop-filter: blur(15px);
            border: 2px solid var(--primary);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5), 0 0 15px rgba(13, 110, 253, 0.6); /* Sombra con toque neón */
        }

        .header-title {
            background: var(--primary);
            color: #fff;
            padding: 35px;
            font-size: 38px;
            font-weight: 900;
            text-align: center;
            letter-spacing: 3px;
            border-bottom: 3px solid #fff;
            text-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        }
        .header-title small {
            display: block;
            font-weight: 400;
            font-size: 18px;
            margin-top: 5px;
            opacity: 0.9;
        }

        .form-label {
            color: var(--text-light);
            font-weight: 600;
            display: block; 
            margin-bottom: 0.5rem;
        }
        
        /* ====================== ESTILOS DEL FORMULARIO NEON (Del segundo archivo, adaptados) ====================== */

        .form-control-neon {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid var(--primary);
            color: white;
            border-radius: 12px;
            transition: all 0.3s;
            appearance: none;
            padding: 10px 15px; 
            width: 100%;
        }
        .form-control-neon:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: var(--primary-hover);
            outline: none;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.5);
        }
        .form-control-neon::placeholder {
            color: var(--text-muted); 
            opacity: 0.7;
        }

        /* Botón de registro */
        .btn-neon {
            background: var(--primary);
            border: none;
            font-weight: 700;
            padding: 18px;
            border-radius: 12px;
            font-size: 1.2rem;
            transition: all 0.3s;
            color: white;
            cursor: pointer;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-transform: uppercase;
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
        }
        .btn-neon:hover {
            background: var(--primary-hover); 
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(13, 110, 253, 0.4);
        }
        
        /* Estilos para el campo de cálculo total (Glassmorphism/Neon) */
        .calc-neon {
            background: rgba(13, 110, 253, 0.15); 
            color: #8ac0ff; 
            padding: 24px;
            border-radius: 14px; 
            text-align: center; 
            font-size: 1.8rem; 
            font-weight: 700;
            border: 2px solid rgba(13, 110, 253, 0.4); 
            letter-spacing: 1px;
            margin-top: 20px;
        }
        .calc-neon span {
            color: #fff;
            text-shadow: 0 0 8px rgba(255, 255, 255, 0.7);
            font-size: 2.2rem;
            margin-left: 10px;
        }

        /* Estilos para mensajes de PHP (adaptados a AdminLTE classes) */
        .alert-success { background-color: var(--success-bg); color: var(--success-color); border: 1px solid #388e3c; } 
        .alert-danger { background-color: var(--danger-bg); color: var(--danger-color); border: 1px solid #ab47bc; } 
        .alert { border-radius: 15px; font-weight: 600; margin-bottom: 25px; }

        /* Corrección para campos de tipo date/number para que se vean bien en el tema oscuro */
        input[type="date"], input[type="number"] {
            color-scheme: dark;
        }

        /* Métodos de pago - estilo neon simple */
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        .pay-option {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(13, 110, 253, 0.35);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .pay-option:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(13, 110, 253, 0.25);
        }
        .pay-option input { display: none; }
        .pay-option i {
            font-size: 2rem;
            margin-bottom: 8px;
            color: var(--primary);
            display: block;
        }
        .pay-option:has(input:checked) {
            background: rgba(13, 110, 253, 0.2);
            border-color: var(--primary);
            box-shadow: 0 0 15px rgba(13, 110, 253, 0.5);
        }
        .pay-option span {
            font-weight: 600;
            color: #d0e0ff;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- Sidebar (Mismo de la configuración) -->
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
                         <a href="registrar_venta.php" class="nav-link active">
                            <i class="nav-icon fas fa-shopping-cart"></i><p>Registrar Venta</p>
                         </a>
                    </li>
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

                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon fas fa-cash-register"></i><p>Ventas</p></a></li>
                    <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon fas fa-chart-bar"></i><p>Reportes</p></a></li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Contenido Principal (Integración del formulario de venta) -->
    <div class="content-wrapper">
        <section class="content pt-5">
            <div class="container-fluid">
                <!-- Usamos la clase 'card' y la centramos con mx-auto -->
                <div class="card mx-auto" style="max-width: 900px;">
                    
                    <div class="header-title">
                        REGISTRO DE VENTA
                    </div>

                    <div class="card-body p-5">
                        
                        <!-- MENSAJE DE ESTADO (Muestra el mensaje de PHP si existe) -->
                        <?php if (!empty($mensaje)): ?>
                            <div class="alert <?php echo $clase_mensaje; ?> text-center p-4">
                                <?php if ($clase_mensaje == 'alert-success'): ?>
                                    <i class='fas fa-check-circle fa-2x mb-2'></i><br>
                                <?php else: ?>
                                    <i class='fas fa-times-circle fa-2x mb-2'></i><br>
                                <?php endif; ?>
                                <?php echo $mensaje; ?>
                            </div>
                        <?php endif; ?>

                        <!-- FORMULARIO DE REGISTRO DE VENTA -->
                        <form method="POST" class="mt-4">
                            <div class="row g-4">
                                
                                <!-- IDs (Usuario y Equipo) -->
                                <div class="col-md-6 mb-3">
                                    <label for="idusuario" class="form-label">ID Usuario</label>
                                    <input type="number" name="idusuario" id="idusuario" min="1" required 
                                            class="form-control-neon" 
                                            placeholder="Ej: 1001 (ID de cliente)"
                                            value="<?php echo get_post_value('idusuario'); ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="idequipo" class="form-label">ID Equipo</label>
                                    <input type="number" name="idequipo" id="idequipo" min="1" required 
                                            class="form-control-neon" 
                                            placeholder="Ej: 501 (ID de producto)"
                                            value="<?php echo get_post_value('idequipo'); ?>">
                                </div>
                                
                                <!-- Cantidad, Fecha, Precio -->
                                <div class="col-md-4 mb-3">
                                    <label for="cantidad" class="form-label">Cantidad</label>
                                    <input type="number" name="cantidad" id="cantidad" min="1" 
                                            value="<?php echo get_post_value('cantidad', '1'); ?>" 
                                            required oninput="calcularTotal()"
                                            class="form-control-neon">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="fecha_venta" class="form-label">Fecha de Venta</label>
                                    <input type="date" name="fecha_venta" id="fecha_venta" 
                                            value="<?php echo get_post_value('fecha_venta', $fecha_actual); ?>" 
                                            required
                                            class="form-control-neon">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="precio" class="form-label">Precio por Unidad</label>
                                    <input type="number" step="0.01" name="precio_venta" id="precio" min="0.01" 
                                            value="<?php echo get_post_value('precio_venta'); ?>"
                                            required oninput="calcularTotal()" placeholder="0.00"
                                            class="form-control-neon">
                                </div>
                                
                                <!-- Total Calculado (Glassmorphism/Neon) -->
                                <div class="col-12 mt-4">
                                    <div class="calc-neon">
                                        TOTAL DE LA VENTA: <span id="total">$0.00</span>
                                    </div>
                                </div>

                                <!-- Métodos de pago (agregado aquí) -->
                                <div class="col-12 mt-5">
                                    <label class="form-label text-center d-block fw-bold mb-3">FORMA DE PAGO</label>
                                    <div class="payment-methods">
                                        <label class="pay-option">
                                            <input type="radio" name="metodo_pago" value="Efectivo" checked required>
                                            <i class="fas fa-money-bill-wave"></i>
                                            <span>Efectivo</span>
                                        </label>
                                        <label class="pay-option">
                                            <input type="radio" name="metodo_pago" value="Tarjeta">
                                            <i class="fas fa-credit-card"></i>
                                            <span>Tarjeta</span>
                                        </label>
                                        <label class="pay-option">
                                            <input type="radio" name="metodo_pago" value="Transferencia">
                                            <i class="fas fa-university"></i>
                                            <span>Transferencia</span>
                                        </label>
                                        <label class="pay-option">
                                            <input type="radio" name="metodo_pago" value="PagoMovil">
                                            <i class="fas fa-mobile-alt"></i>
                                            <span>Pago Móvil</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Botón de Registro -->
                                <div class="col-12 mt-5">
                                    <button type="submit" name="registrar" class="btn-neon">
                                        <i class="fas fa-cash-register mr-3"></i> 
                                        CONFIRMAR Y REGISTRAR VENTA
                                    </button>
                                </div>
                                
                                <div class="col-12 mt-3 text-center">
                                     <!-- Enlace que usa el estilo de botón del primer archivo -->
                                     <a href="index.php" class="btn btn-outline-secondary btn-lg px-5">
                                         VOLVER AL INICIO
                                     </a>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<script>
    // Función para calcular el total de la venta dinámicamente
    function calcularTotal() {
        const cantInput = document.getElementById('cantidad');
        const precioInput = document.getElementById('precio');
        const totalSpan = document.getElementById('total');

        // Parseamos los valores, usando 0 si no son válidos (para evitar NaN)
        const cant = parseFloat(cantInput.value) || 0;
        // Reemplazamos comas por puntos si el usuario usó una coma como separador decimal
        const precioValue = precioInput.value.replace(',', '.'); 
        const precio = parseFloat(precioValue) || 0;
        
        // Calculamos el total y lo formateamos a dos decimales, agregando separador de miles
        totalSpan.textContent = '$' + (cant * precio).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }
    
    // Llamar a calcularTotal al cargar la página para inicializar el valor si hay datos previos
    window.onload = function () {
        calcularTotal();
    };
</script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>


<script>
// Intentamos recuperar el carrito preparado para la venta
const carritoVenta = JSON.parse(localStorage.getItem('carritoParaVenta') || '[]');

// Limpiamos para evitar que se reutilice en futuras visitas
localStorage.removeItem('carritoParaVenta');

let totalCarrito = 0;
let descripcionProductos = "";

if (carritoVenta.length > 0) {
    // Calculamos total y armamos descripción
    carritoVenta.forEach(item => {
        const subtotal = item.precio * item.cantidad;
        totalCarrito += subtotal;
        descripcionProductos += `${item.nombre} (x${item.cantidad}) - $${subtotal}\n`;
    });

    // Rellenamos automáticamente los campos más importantes
    document.getElementById('cantidad').value = 1;           // o puedes sumar todas las cantidades
    document.getElementById('precio').value = totalCarrito.toFixed(2);
    document.getElementById('total').textContent = '$' + totalCarrito.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");

    // Opcional: mostrar resumen visual al usuario
    const resumenDiv = document.createElement('div');
    resumenDiv.className = 'alert alert-info mt-4';
    resumenDiv.innerHTML = `
        <h4>Resumen del carrito listo para registrar:</h4>
        <pre style="background:#0d1f45; padding:15px; border-radius:10px; color:#a5d6ff;">${descripcionProductos.trim()}</pre>
        <strong>Total a registrar: $${totalCarrito.toFixed(2)}</strong>
    `;
    document.querySelector('.card-body').insertBefore(resumenDiv, document.querySelector('form'));
}
else {
    // Opcional: advertencia si llega sin carrito
    const aviso = document.createElement('div');
    aviso.className = 'alert alert-warning mt-4';
    aviso.textContent = "No se detectó ningún carrito pendiente. Por favor selecciona productos primero.";
    document.querySelector('.card-body').prepend(aviso);
}

// Mantener funcionalidad del cálculo (por si el usuario modifica manualmente)
function calcularTotal() {
    const cant = parseFloat(document.getElementById('cantidad').value) || 0;
    const precio = parseFloat(document.getElementById('precio').value.replace(',', '.')) || 0;
    document.getElementById('total').textContent = 
        '$' + (cant * precio).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

document.getElementById('cantidad').addEventListener('input', calcularTotal);
document.getElementById('precio').addEventListener('input', calcularTotal);
</script>
</body>
</html>