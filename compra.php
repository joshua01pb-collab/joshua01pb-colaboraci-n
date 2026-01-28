<?php
$servidor = "localhost";
$usuario_db = "root";
$clave_db = "";
$base_datos = "computo";

$conn = mysqli_connect($servidor, $usuario_db, $clave_db, $base_datos);
$conn->set_charset("utf8mb4");

if (!$conn) {
    die("Conexión fallida: " . mysqli_connect_error());
}

// Variables para mensajes
$mensaje = "";
$tipo_mensaje = "";

// LÓGICA DE REGISTRO
if (isset($_POST['registrar'])) {
    $id_usuario    = mysqli_real_escape_string($conn, $_POST['idusuario']);
    $id_equipo     = mysqli_real_escape_string($conn, $_POST['idequipo']);
    $proveedor     = mysqli_real_escape_string($conn, $_POST['proveedor']);
    $cantidad      = mysqli_real_escape_string($conn, $_POST['cantidad']);
    $precio_compra = mysqli_real_escape_string($conn, $_POST['precio_compra']);

    $inses = "INSERT INTO compras (idusuario, idequipo, cantidad, 
    precio_compra, fecha_compra, proveedor)
              VALUES ('$id_usuario', '$id_equipo',  '$cantidad', 
               '$precio_compra', CURRENT_TIMESTAMP, '$proveedor')";

    if (mysqli_query($conn, $inses)) {
        // HTML para alerta de éxito con el estilo de la plantilla
        $mensaje = "<div class='alert alert-success text-center p-4'><i class='fas fa-check-circle fa-2x mb-2'></i><br>¡Compra registrada con éxito en el inventario!</div>";
    } else {
        // HTML para alerta de error
        $mensaje = "<div class='alert alert-danger text-center p-4'><i class='fas fa-exclamation-triangle fa-2x mb-2'></i><br>Error al registrar: " . mysqli_error($conn) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compras | NeonTech</title>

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
            box-shadow: 0 0 20px rgba(13, 110, 253, 0.2);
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
            margin-bottom: 8px;
        }

        .form-control, .input-group-text {
            background: rgba(255,255,255,0.1);
            border: 1px solid var(--primary);
            color: white;
            border-radius: 12px;
            padding: 12px;
        }

        .form-control:focus {
            background: rgba(255,255,255,0.2);
            border-color: var(--primary-hover);
            color: white;
            box-shadow: 0 0 10px rgba(13, 110, 253, 0.5);
        }

        /* Estilo para inputs readonly o disabled */
        .form-control:disabled, .form-control[readonly] {
            background-color: rgba(0, 0, 0, 0.3);
            border-color: #444;
            color: #aaa;
        }

        .btn-primary {
            background: var(--primary);
            border: none;
            font-weight: 700;
            padding: 14px 50px;
            border-radius: 50px;
            transition: all 0.3s;
            color: white;
            width: 100%;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-4px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
        }

        .total-display {
            background: rgba(13, 110, 253, 0.1);
            border: 2px dashed var(--primary);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            margin-top: 20px;
        }
        
        .total-amount {
            font-size: 2.5rem;
            font-weight: 800;
            color: #fff;
            text-shadow: 0 0 10px var(--primary);
        }

        .alert-success, .alert-danger {
            border-radius: 15px;
            font-weight: 600;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="index.php" class="brand-link text-center">
            <i class="fas fa-microchip fa-beat"></i>
            <span class="brand-text d-block mt-2"> NeonTech </span>
            <small>Compras</small>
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
                        <a href="#" class="nav-link active">
                            <i class="nav-icon fas fa-shopping-cart"></i><p>Compras</p>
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
                <div class="card mx-auto" style="max-width: 1000px;">
                    <div class="header-title">
                        REGISTRO DE COMPRAS
                    </div>

                    <div class="card-body p-5">

                        <?php echo $mensaje; ?>

                        <form method="POST" class="mt-4" onsubmit="calcularTotal()">
                            <div class="row g-4">
                                
                               

                                <div class="col-md-4">
                                    <label class="form-label">ID Usuario</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="number" name="idusuario" class="form-control" min="1" required placeholder="Ej: 1001">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">ID Equipo</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-laptop"></i></span>
                                        <input type="number" name="idequipo" class="form-control" min="1" required placeholder="Ej: 501">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Proveedor</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-truck"></i></span>
                                        <input type="text" name="proveedor" class="form-control" required placeholder="Nombre de la empresa proveedora">
                                    </div>
                                </div>

                                

                                <div class="col-md-4">
                                    <label class="form-label">Cantidad</label>
                                    <input type="number" name="cantidad" id="cantidad" class="form-control" min="1" value="1" required onchange="calcularTotal()" onkeyup="calcularTotal()">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Precio Unitario</label>
                                    <input type="number" step="0.01" name="precio_compra" id="precio" class="form-control" min="0.01" required onchange="calcularTotal()" onkeyup="calcularTotal()" placeholder="0.00">
                                </div>

                                <div class="col-12">
                                    <div class="total-display">
                                        <span class="text-muted d-block mb-2 text-uppercase font-weight-bold">Total Estimado</span>
                                        <span id="total" class="total-amount">$0.00</span>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-5">
                                <button type="submit" name="registrar" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save me-2"></i> GUARDAR COMPRA
                                </button>
                                <a href="index.html" class="btn btn-outline-secondary btn-lg px-5 mt-3" style="color:white; border-color:white;">
                                    CANCELAR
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

<script>
    // Script Calculadora
    function calcularTotal() {
        const cant = parseFloat(document.getElementById('cantidad').value) || 0;
        const precio = parseFloat(document.getElementById('precio').value) || 0;
        const total = cant * precio;
        
        // Formatear a moneda
        const formatter = new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD',
        });
        
        document.getElementById('total').textContent = formatter.format(total);
    }
    
    // Ejecutar al cargar por si hay valores por defecto
    window.addEventListener('load', calcularTotal);
</script>

</body>
</html>