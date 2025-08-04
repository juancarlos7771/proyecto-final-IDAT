<?php
include ('app/config.php');
include ('layout/sesion.php');

include ('layout/parte1.php');
include ('app/controllers/usuarios/listado_de_usuarios.php');
include ('app/controllers/roles/listado_de_roles.php');
include ('app/controllers/categorias/listado_de_categoria.php');
include ('app/controllers/almacen/listado_de_productos.php');
include ('app/controllers/proveedores/listado_de_proveedores.php');
include ('app/controllers/compras/listado_de_compras.php');
include ('app/controllers/ventas/listado_de_ventas.php');
include ('app/controllers/clientes/listado_de_clientes.php');
?>
 <!-- ChartJS -->
 <script src="vistas/assets/plugins/chart.js/Chart.min.js"></script>
<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de ventas</title>

    <!-- Google Font, Font Awesome, Theme style, SweetAlert2, DataTables, jQuery links ... -->

    <!-- Libreria Sweetallert2-->
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- DataTables -->
    <!-- ... (otros enlaces) ... -->

    <!-- jQuery -->
    <script src="<?php echo $URL;?>/public/templeates/AdminLTE-3.2.0/plugins/jquery/jquery.min.js"></script>

    <!-- ... (otros scripts) ... -->
    
    <!-- Estilos para el contenido scrollable -->
    <style>
        .content {
            overflow-y: auto;
            max-height: calc(100vh - 58px); /* 58px es aproximadamente la altura de la cabecera */
        }
    </style>
</head>
<body class="hold-transition sidebar-mini">

<div class="wrapper">
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <h1 class="m-0">Bienvenido a La Tienda Los Gemelos - <?php echo $rol_sesion; ?> </h1>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->
        <!-- Main content -->
        <div class="content">
            <div class="container-fluid">

            Contenido del sistema
            <br><br>
            <?php
                            if ($id_usuario_sesion) {
                                // Obtener el ID del rol del usuario
                                $sql_rol_usuario = "SELECT id_rol FROM tb_usuarios WHERE id_usuario = :id_usuario";
                                $query_rol_usuario = $pdo->prepare($sql_rol_usuario);
                                $query_rol_usuario->bindParam(':id_usuario', $id_usuario_sesion, PDO::PARAM_INT);
                                $query_rol_usuario->execute();

                                $id_rol_usuario = $query_rol_usuario->fetchColumn();

                                if ($id_rol_usuario) {
                                    // Obtener las opciones permitidas para el rol del usuario
                                    $sql_opciones = "SELECT id_opcion FROM roles_opciones WHERE id_rol = :id_rol";
                                    $query_opciones = $pdo->prepare($sql_opciones);
                                    $query_opciones->bindParam(':id_rol', $id_rol_usuario, PDO::PARAM_INT);
                                    $query_opciones->execute();

                                    $opciones_permitidas = $query_opciones->fetchAll(PDO::FETCH_COLUMN);

                                    // Imprime los resultados para verificar
                                    //var_dump($opciones_permitidas);
                                } else {
                                    echo "El usuario no tiene un rol definido.";
                                }
                            } else {
                                echo "No se ha iniciado sesión.";
                            }
                            ?>

            <div class="row">

            <?php if (in_array(4, $opciones_permitidas)): ?>              
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <?php
                            $contador_de_usuarios = 0;
                            foreach ($usuarios_datos as $usuarios_dato){
                                $contador_de_usuarios = $contador_de_usuarios + 1;
                            }
                            ?>
                            <h3><?php echo $contador_de_usuarios;?></h3>
                            <p>Usuarios Registrados</p>
                        </div>
                        <a href="<?php echo $URL;?>/usuarios/index.php">
                            <div class="icon">
                                <i class="fas fa-user-plus"></i>
                            </div>
                        </a>
                        <a href="<?php echo $URL;?>/usuarios" class="small-box-footer">
                            Más detalle <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (in_array(5, $opciones_permitidas)): ?>                   
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <?php
                            $contador_de_roles = 0;
                            foreach ($roles_datos as $roles_dato){
                                $contador_de_roles = $contador_de_roles + 1;
                            }
                            ?>
                            <h3><?php echo $contador_de_roles;?></h3>
                            <p>Roles Registrados</p>
                        </div>
                        <a href="<?php echo $URL;?>/roles/index.php">
                            <div class="icon">
                                <i class="fas fa-address-card"></i>
                            </div>
                        </a>
                        <a href="<?php echo $URL;?>/roles" class="small-box-footer">
                            Más detalle <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (in_array(6, $opciones_permitidas)): ?>             
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <?php
                            $contador_de_categorias = 0;
                            foreach ($categorias_datos as $categorias_dato){
                                $contador_de_categorias = $contador_de_categorias + 1;
                            }
                            ?>
                            <h3><?php echo $contador_de_categorias;?></h3>
                            <p>Categorías Registrados</p>
                        </div>
                        <a href="<?php echo $URL;?>/categorias">
                            <div class="icon">
                                <i class="fas fa-tags"></i>
                            </div>
                        </a>
                        <a href="<?php echo $URL;?>/categorias" class="small-box-footer">
                            Más detalle <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <?php endif; ?>           
                
                <?php if (in_array(2, $opciones_permitidas)): ?>   
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <?php
                            $contador_de_productos = 0;
                            foreach ($productos_datos as $productos_dato){
                                $contador_de_productos = $contador_de_productos + 1;
                            }
                            ?>
                            <h3><?php echo $contador_de_productos;?></h3>
                            <p>Productos Registrados</p>
                        </div>
                        <a href="<?php echo $URL;?>/almacen/index.php">
                            <div class="icon">
                                <i class="fas fa-list"></i>
                            </div>
                        </a>
                        <a href="<?php echo $URL;?>/almacen" class="small-box-footer">
                            Más detalle <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <?php endif; ?>            



                <?php if (in_array(7, $opciones_permitidas)): ?>            
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-dark">
                        <div class="inner">
                            <?php
                            $contador_de_proveedores = 0;
                            foreach ($proveedores_datos as $proveedores_dato){
                                $contador_de_proveedores = $contador_de_proveedores + 1;
                            }
                            ?>
                            <h3><?php echo $contador_de_proveedores;?></h3>
                            <p>Proveedores Registrados</p>
                        </div>
                        <a href="<?php echo $URL;?>/proveedores">
                            <div class="icon">
                                <i class="fas fa-car"></i>
                            </div>
                        </a>
                        <a href="<?php echo $URL;?>/proveedores" class="small-box-footer">
                            Más detalle <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <?php endif; ?>             


                <?php if (in_array(8, $opciones_permitidas)): ?>              
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <?php
                            $contador_de_compras = 0;
                            foreach ($compras_datos as $compras_dato){
                                $contador_de_compras = $contador_de_compras + 1;
                            }
                            ?>
                            <h3><?php echo $contador_de_compras;?></h3>
                            <p>Compras Registradas</p>
                        </div>
                        <a href="<?php echo $URL;?>/compras">
                            <div class="icon">
                                <i class="fas fa-cart-plus"></i>
                            </div>
                        </a>
                        <a href="<?php echo $URL;?>/compras" class="small-box-footer">
                            Más detalle <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <?php endif; ?>             


                <?php if (in_array(1, $opciones_permitidas)): ?>              
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <?php
                            $contador_de_ventas = 0;
                            foreach ($ventas_datos as $ventas_dato){
                                $contador_de_ventas = $contador_de_ventas + 1;
                            }
                            ?>
                            <h3><?php echo $contador_de_ventas;?></h3>
                            <p>Ventas Registradas</p>
                        </div>
                        <a href="<?php echo $URL;?>/ventas">
                            <div class="icon">
                                <i class="fas fa-shopping-basket"></i>
                            </div>
                        </a>
                        <a href="<?php echo $URL;?>/ventas" class="small-box-footer">
                            Más detalle <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <?php endif; ?>             

                <?php if (in_array(3, $opciones_permitidas)): ?> 
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <?php
                            $contador_de_clientes = 0;
                            foreach ($clientes_datos as $clientes_dato){
                                $contador_de_clientes = $contador_de_clientes + 1;
                            }
                            ?>
                            <h3><?php echo $contador_de_clientes;?></h3>
                            <p>Clientes Registradas</p>
                        </div>
                        <a href="<?php echo $URL;?>/clientes">
                            <div class="icon">
                                <i class="fas fa-user-friends"></i>
                            </div>
                        </a>
                        <a href="<?php echo $URL;?>/clientes" class="small-box-footer">
                            Más detalle <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <?php endif; ?>   
                </div>  
                <!-- Enlace a la biblioteca Papa Parse desde un CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/PapaParse/5.3.0/papaparse.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">

<div class="row">
    <div class="col-12">
        <div class="card card-gray shadow">
            <div class="card-header">
                <h3 class="card-title" id="title-header">Ventas del Día</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID de venta</th>
                            <th>Número de venta</th>
                            <th>ID del cliente</th>
                            <th>Monto total pagado</th>
                            <th>Tipo de pago</th>
                            <th>Fecha de creación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $totalSum = 0; // Variable para almacenar la suma de montos totales

                        // Aquí iría tu código PHP para obtener y mostrar los datos de ventas
                        // Consultar la base de datos para obtener las ventas del día actual
                        $sql = "SELECT * FROM tb_ventas WHERE DATE(fyh_creacion) = CURDATE()";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute();

                        // Obtener los resultados de la consulta
                        $ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        // Imprimir la lista de ventas
                        foreach ($ventas as $venta) {
                            $totalSum += $venta['total_pagado']; // Sumar el monto total al totalSum
                            // Ejemplo de impresión de una fila en la tabla con comillas dobles para campos que pueden contener comas
                            echo '<tr>';
                            echo '<td>' . $venta['id_venta'] . '</td>';
                            echo '<td>' . $venta['nro_venta'] . '</td>';
                            echo '<td>' . $venta['id_cliente'] . '</td>';
                            echo '<td>' . $venta['total_pagado'] . '</td>';
                            echo '<td>' . $venta['tipo_pago_texto'] . '</td>';
                            echo '<td>' . $venta['fyh_creacion'] . '</td>';
                            echo '</tr>';
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">Total:</th>
                            <th class="total-cell"><?php echo $totalSum; ?></th>
                            <th colspan="2"></th>
                        </tr>
                        <tr>
                            <th colspan="3"></th>
                            <th></th>
                            <th colspan="2"></th>
                        </tr>
                    </tfoot>

                </table>
            </div>
        </div>
    </div>


                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Agrega la biblioteca DataTables -->
<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>

<!-- Agrega el script para inicializar DataTables y los botones de exportación -->
<script>
    $(document).ready(function() {
        $("#example1").DataTable({
            "pageLength": 5,
            "language": {
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Compras",
                "infoEmpty": "Mostrando 0 a 0 de 0 Compras",
                "infoFiltered": "(Filtrado de _MAX_ total Compras)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Compras",
                "loadingRecords": "Cargando...",
                "processing": "Procesando...",
                "search": "Buscador:",
                "zeroRecords": "Sin resultados encontrados",
                "paginate": {
                    "first": "Primero",
                    "last": "Ultimo",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
            "responsive": true, 
            "lengthChange": true, 
            "autoWidth": false,
            "dom": 'lBfrtip', // Para mostrar solo los botones de exportación y el selector de columnas
            "buttons": [
                {
                    extend: 'copy',
                    text: 'Copiar'
                },
                {
                    extend: 'pdf',
                    text: 'PDF',
                    customize: function (doc) {
                    // Agregar el total al final del PDF
                    doc.content.push({
                        text: 'Total: ' + $('.total-cell').text(),
                        alignment: 'center'
                    });
                }
                },
                {
                    extend: 'csv',
                    text: 'CSV'
                },
                {
                    extend: 'excel',
                    text: 'Excel'  
                
                },
                {
                    extend: 'print',
                    text: 'Imprimir',
                    footer: true
                },
                {
                    extend: 'colvis',
                    text: 'Visor de columnas'
                }
            ],
        });
    });
</script>
<div class="card card-gray shadow">
    <div class="card-header">
        <h3 class="card-title">Cantidad de Productos Vendidos</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <canvas id="doughnutChart" style="min-height: 250px; height: 300px; max-height: 350px; width: 100%;"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Consulta SQL para obtener la cantidad de productos vendidos por producto
    <?php
    $sql = "SELECT p.nombre AS nombre_producto, SUM(c.cantidad) AS cantidad_vendida
            FROM tb_carrito c
            JOIN tb_almacen p ON c.id_producto = p.id_producto
            GROUP BY p.nombre";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $productosVendidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $nombreDeProductos = [];
    $cantidadVendidaPorProducto = [];
    foreach ($productosVendidos as $producto) {
        $nombreDeProductos[] = $producto['nombre_producto'];
        $cantidadVendidaPorProducto[] = (int) $producto['cantidad_vendida'];
    }
    ?>

    // Configurar y generar el gráfico de dona usando Chart.js
    var ctx = document.getElementById('doughnutChart').getContext('2d');
    var doughnutChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($nombreDeProductos); ?>,
            datasets: [{
                data: <?php echo json_encode($cantidadVendidaPorProducto); ?>,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        font: {
                            size: 12
                        }
                    }
                }
            }
        }
    });
</script>



                   
            <div class="row">
    <div class="col-12">
        <div class="card card-gray shadow">
            <div class="card-header">
                <h3 class="card-title" id="title-header">Monto Total de Ventas por Día</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Agregar un formulario para seleccionar el mes y el año -->
                <form method="post" action="" id="filterForm">
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="selectMonth">Seleccionar Mes:</label>
                            <select class="form-control" id="selectMonth" name="selectMonth">
                                <!-- Opciones para seleccionar el mes -->
                                <option value="1">Enero</option>
                                <option value="2">Febrero</option>
                                <option value="3">Marzo</option>
                                <option value="4">Abril</option>
                                <option value="5">Mayo</option>
                                <option value="6">Junio</option>
                                <option value="7">Julio</option>
                                <option value="8">Agosto</option>
                                <option value="9">Septiembre</option>
                                <option value="10">Octubre</option>
                                <option value="11">Noviembre</option>
                                <option value="12">Diciembre</option>
                                <!-- ... Agregar las opciones restantes para los meses ... -->
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="selectYear">Seleccionar Año:</label>
                            <select class="form-control" id="selectYear" name="selectYear">
                                <!-- Opciones para seleccionar el año -->
                                <option value="2022">2022</option>
                                <option value="2023">2023</option>
                                <option value="2024">2024</option>
                                <option value="2025">2025</option>
                                <option value="2026">2026</option>
                                <!-- ... Agregar las opciones restantes para los años ... -->
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label>&nbsp;</label>
                            <button type="submit" class="btn btn-primary">Mostrar Gráfico</button>
                        </div>
                    </div>
                </form>

                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $selectedMonth = $_POST['selectMonth'];
                    $selectedYear = $_POST['selectYear'];

                    // Consulta SQL para obtener las ventas por día del mes y año seleccionados
                    $sql = "SELECT DATE(fyh_creacion) AS dia, SUM(total_pagado) AS total FROM tb_ventas WHERE MONTH(fyh_creacion) = :mes AND YEAR(fyh_creacion) = :anio GROUP BY dia";
                    $stmt = $pdo->prepare($sql);
                    $stmt->bindValue(':mes', $selectedMonth, PDO::PARAM_INT);
                    $stmt->bindValue(':anio', $selectedYear, PDO::PARAM_INT);
                    $stmt->execute();

                    // Obtener los resultados de la consulta
                    $ventas_por_dia = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    // Crear arrays para etiquetas y montos
                    $etiquetas = [];
                    $montos = [];

                    // Recorrer los datos de ventas por día y llenar los arrays de etiquetas y montos
                    foreach ($ventas_por_dia as $venta) {
                        $etiquetas[] = $venta['dia'];
                        $montos[] = (float)$venta['total'];
                    }

                    // Convertir arrays a formato JSON
                    $etiquetas_json = json_encode($etiquetas);
                    $montos_json = json_encode($montos);
                }
                ?>

                <canvas id="barChart" style="min-height: 250px; height: 300px; max-height: 350px; width: 100%;"></canvas>
                <script>
                    // Configurar y generar el gráfico de barras usando Chart.js
                    var ctx = document.getElementById('barChart').getContext('2d');
                    var barChart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: <?php echo $etiquetas_json; ?>,
                            datasets: [{
                                label: 'Monto total de Ventas por día',
                                data: <?php echo $montos_json; ?>,
                                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            maintainAspectRatio: false,
                            responsive: true,
                            scales: {
                                x: {
                                    grid: {
                                        display: false
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function (value, index, values) {
                                            return '$' + value;
                                        }
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'top',
                                    labels: {
                                        font: {
                                            size: 12
                                        }
                                    }
                                }
                            }
                        }
                    });
                   
                </script>
            </div>
        </div>
    </div>
</div>

             
              <!-- ./ end card-body -->
             <div class="row">

             <div class="col-12">

                 <div class="card card-gray shadow">

                     <div class="card-header">

                         <h3 class="card-title" id="title-header">N° de Ventas del por Mes </h3>
                         

                         <div class="card-tools">

                             <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                 <i class="fas fa-minus"></i>
                             </button>
                             <button type="button" class="btn btn-tool" data-card-widget="remove">
                                 <i class="fas fa-times"></i>
                             </button>

                         </div> <!-- ./ end card-tools -->

                     </div> <!-- ./ end card-header -->


                     <div class="card-body">
                        
                     <div class="form-group">
                        <label for="select-year">Seleccionar Año:</label>
                        <select id="select-year" class="form-control custom-select">
                            <?php
                            // Obtener el año actual
                            $currentYear = date('Y');
                            
                            // Agregar opciones desde 2020 hasta 2025
                            for ($year = 2020; $year <= 2025; $year++) {
                                echo "<option value=\"$year\">$year</option>";
                            }
                            ?>
                        </select>
                    </div>

                         <div class="chart">
                         <?php
                            $sql = "SELECT MONTH(fyh_creacion) AS mes, COUNT(*) AS total_ventas
                                    FROM tb_ventas
                                    GROUP BY mes";
                            $stmt = $pdo->prepare($sql);
                            $stmt->execute();
                            $ventas_por_mes = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            ?>
                            <?php
                                $meses = [];
                                $totales_ventas = [];
                                
                                foreach ($ventas_por_mes as $venta) {
                                    // Obtén el nombre del mes a partir de su número
                                    $nombre_mes = date("F", mktime(0, 0, 0, $venta['mes'], 1));
                                    
                                    // Agrega el nombre del mes y el total de ventas a los arrays
                                    $meses[] = $nombre_mes;
                                    $totales_ventas[] = $venta['total_ventas'];
                                }
                                ?>

                               

                             <canvas id="barChart2" style="min-height: 250px; height: 300px; max-height: 350px; width: 100%;">
                             <style>
                                .custom-select {
                                    max-width: 150px; /* Ancho máximo del select */
                                }
                            </style>
                                <!-- Agregar este script en el lugar donde quieres mostrar el gráfico de barras -->
                                <script>
                                    document.getElementById('select-year').addEventListener('change', function() {
                                    // Obtener el valor seleccionado (año)
                                    var selectedYear = this.value;
                                    
                                    // Hacer una solicitud AJAX para obtener los datos para el año seleccionado
                                    // Puedes usar una petición AJAX para obtener los datos del servidor
                                    // Aquí, por simplicidad, usaremos datos de ejemplo directamente en el cliente.
                                    // En un escenario real, deberías hacer una solicitud al servidor y obtener los datos en formato JSON.

                                    // Ejemplo de datos de ventas por mes para cada año
                                    var dataPorAnio = {
                                        "2023": [25, 32, 40, 18, 50, 38, 45, 30, 28, 35, 42, 48],
                                        "2022": [20, 28, 35, 15, 45, 33, 38, 25, 23, 30, 37, 42]
                                        // Agregar más datos para años anteriores o futuros si es necesario
                                    };

                                    // Obtener los datos para el año seleccionado
                                    var datosParaAnio = dataPorAnio[selectedYear];

                                    // Actualizar el gráfico con los datos del año seleccionado
                                    barChart.data.datasets[0].data = datosParaAnio;
                                    barChart.update();
                                });
                                // Datos de ejemplo para el gráfico (reemplaza estos datos con los tuyos)
                                var meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
                                var totales_ventas = [25, 32, 40, 18, 50, 38, 45, 30, 28, 35, 42, 48];

                                // Configurar y generar el gráfico de barras usando Chart.js
                                var ctx = document.getElementById('barChart2').getContext('2d');
                                var barChart = new Chart(ctx, {
                                    type: 'bar',
                                    data: {
                                        labels: meses,
                                        datasets: [{
                                            label: 'N° de Ventas por Mes',
                                            data: totales_ventas,
                                            backgroundColor: 'rgba(54, 162, 235, 0.7)',
                                            borderColor: 'rgba(54, 162, 235, 1)',
                                            borderWidth: 1
                                        }]
                                    },
                                    options: {
                                        maintainAspectRatio: false,
                                        responsive: true,
                                        scales: {
                                            x: {
                                                grid: {
                                                    display: false
                                                }
                                            },
                                            y: {
                                                beginAtZero: true,
                                                ticks: {
                                                    precision: 0 // Mostrar solo números enteros en el eje Y
                                                }
                                            }
                                        },
                                        plugins: {
                                            legend: {
                                                display: true,
                                                position: 'top',
                                                labels: {
                                                    font: {
                                                        size: 12
                                                    }
                                                }
                                            }
                                        }
                                    }
                                });
                            </script>
                             </canvas>

                         </div>

                     </div> <!-- ./ end card-body -->

                 </div>

             </div>
             </div> 
              <!-- ./ end card-body -->                      
              <div class="row">
    <div class="col-12">
        <div class="card card-gray shadow">
            <div class="card-header">
                <h3 class="card-title" id="title-header">Monto total de Ventas del por Mes</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label for="select-year-mes">Seleccionar Año:</label>
                    <select id="select-year-mes" class="form-control custom-select">
                        <?php
                        // Obtener el año actual
                        $currentYear = date('Y');
                        
                        // Agregar opciones desde 2020 hasta 2025
                        for ($year = 2020; $year <= 2025; $year++) {
                            echo "<option value=\"$year\">$year</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="chart">
                    <?php
                        $sql = "SELECT MONTH(fyh_creacion) AS mes, SUM(total_pagado) AS monto_total
                                FROM tb_ventas
                                GROUP BY mes";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute();
                        $ventas_por_mes = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    ?>
                    <?php
                        $meses = [];
                        $montos_totales = [];

                        // Inicializar el array con ceros para todos los meses
                        $montos_totales_por_mes = array_fill(1, 12, 0);
                        
                        foreach ($ventas_por_mes as $venta) {
                            $mes = (int)$venta['mes'];
                            $monto_total = (float)$venta['monto_total'];

                            // Asignar el monto total de ventas al mes correspondiente
                            $montos_totales_por_mes[$mes] = $monto_total;
                        }

                        // Obtener el nombre completo de los meses
                        $nombre_meses = array_map(function ($mes) {
                            return date("F", mktime(0, 0, 0, $mes, 1));
                        }, array_keys($montos_totales_por_mes));

                        // Agregar los datos al array para el gráfico
                        foreach ($montos_totales_por_mes as $monto_total) {
                            $montos_totales[] = $monto_total;
                        }
                    ?>

                    <canvas id="barChartMes" style="min-height: 250px; height: 300px; max-height: 350px; width: 100%;"></canvas>
                    <style>
                        .custom-select {
                            max-width: 150px; /* Ancho máximo del select */
                        }
                    </style>
                    <script>
                        document.getElementById('select-year-mes').addEventListener('change', function() {
                            var selectedYear = this.value;
                            
                            // Hacer una solicitud AJAX para obtener los datos para el año seleccionado
                            // Puedes usar una petición AJAX para obtener los datos del servidor
                            // Aquí, por simplicidad, usaremos datos de ejemplo directamente en el cliente.
                            // En un escenario real, deberías hacer una solicitud al servidor y obtener los datos en formato JSON.

                            // Ejemplo de datos de ventas por mes para cada año
                            var dataPorAnio = {
                                "2023": [12000, 8000, 14000, 10000, 16000, 9000, 18000],
                                "2022": [11000, 7500, 13500, 9000, 15500, 8500, 17500]
                                // Agregar más datos para años anteriores o futuros si es necesario
                            };

                            // Obtener los datos para el año seleccionado
                            var datosParaAnio = dataPorAnio[selectedYear];

                            // Actualizar el gráfico con los datos del año seleccionado
                            barChartMes.data.datasets[0].data = datosParaAnio;
                            barChartMes.update();
                        });

                        // Datos de ejemplo para el gráfico (reemplaza estos datos con los tuyos)
                        var etiquetasMes = <?php echo json_encode($nombre_meses); ?>;
                        var montosTotalesMes = <?php echo json_encode($montos_totales); ?>;

                        // Configurar y generar el gráfico de barras usando Chart.js
                        var ctxMes = document.getElementById('barChartMes').getContext('2d');
                        var barChartMes = new Chart(ctxMes, {
                            type: 'bar',
                            data: {
                                labels: etiquetasMes,
                                datasets: [{
                                    label: 'Monto Total de Ventas por Mes',
                                    data: montosTotalesMes,
                                    backgroundColor: 'rgba(54, 162, 235, 0.5)', // Color de las barras
                                    borderColor: 'rgba(54, 162, 235, 1)', // Color del borde de las barras
                                    borderWidth: 1 // Ancho del borde de las barras
                                }]
                            },
                            options: {
                                maintainAspectRatio: false,
                                responsive: true,
                                scales: {
                                    y: {
                                        beginAtZero: true, // Iniciar el eje y desde cero
                                        ticks: {
                                            callback: function(value, index, values) {
                                                // Formatea el valor del eje y con el símbolo de moneda o formato deseado
                                                return '$' + value;
                                            }
                                        }
                                    }
                                },
                                plugins: {
                                    tooltip: {
                                        callbacks: {
                                            label: function(context) {
                                                // Formatea el valor del tooltip con el símbolo de moneda o formato deseado
                                                return '$' + context.parsed.y;
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>

             
             <div class="row">

             <div class="col-12">

                 <div class="card card-gray shadow">

                     <div class="card-header">

                         <h3 class="card-title" id="title-header">N° de Ventas del por Día </h3>

                         <div class="card-tools">

                             <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                 <i class="fas fa-minus"></i>
                             </button>
                             <button type="button" class="btn btn-tool" data-card-widget="remove">
                                 <i class="fas fa-times"></i>
                             </button>

                         </div> <!-- ./ end card-tools -->

                     </div> <!-- ./ end card-header -->


                     <div class="card-body">

                         <div class="chart">
                         <?php
                            $sql = "SELECT DATE(fyh_creacion) AS dia, COUNT(*) AS numero_ventas
                                    FROM tb_ventas
                                    GROUP BY dia";
                            $stmt = $pdo->prepare($sql);
                            $stmt->execute();
                            $ventas_por_dia = $stmt->fetchAll(PDO::FETCH_ASSOC);
                             ?>
                            <?php
                                $dias = [];
                                $num_ventas = [];
                                
                                foreach ($ventas_por_dia as $venta) {
                                    // Agrega la fecha del día y el número de ventas a los arrays
                                    $dias[] = $venta['dia'];
                                    $num_ventas[] = $venta['numero_ventas'];
                                }
                                ?>

                               

                             <canvas id="barChart4" style="min-height: 250px; height: 300px; max-height: 350px; width: 100%;">
                                <!-- Agregar este script en el lugar donde quieres mostrar el gráfico de barras -->
                                <script>
                                    // Obtén el contexto del canvas
                                    var ctx = document.getElementById('barChart4').getContext('2d');
                                    
                                    // Configura los datos y opciones del gráfico
                                    var data = {
                                        labels: <?php echo json_encode($dias); ?>,
                                        datasets: [{
                                            label: 'Número de Ventas por Día',
                                            data: <?php echo json_encode($num_ventas); ?>,
                                            fill: false, // Sin relleno de área debajo de la línea
                                            borderColor: 'rgba(75, 192, 192, 1)', // Color de la línea
                                            borderWidth: 2 // Ancho de la línea
                                        }]
                                    };
                                    
                                    var options = {
                                        scales: {
                                            y: {
                                                beginAtZero: true, // Iniciar el eje y desde cero
                                                ticks: {
                                                    stepSize: 1 // Mostrar solo valores enteros en el eje y
                                                }
                                            }
                                        }
                                    };
                                    
                                    // Crea el gráfico de líneas
                                    var chart = new Chart(ctx, {
                                        type: 'line',
                                        data: data,
                                        options: options
                                    });
                                </script>
                             </canvas>

                         </div>

                     </div> <!-- ./ end card-body -->

                 </div>

             </div>
             </div> 
             </div>                      
            </div>

            <!-- /.row -->
        </div><!-- /.container-fluid -->
    
    <!-- /.content -->
</div>
</body>
</html>
<!-- /.content-wrapper -->

<?php include ('layout/parte2.php'); ?>







