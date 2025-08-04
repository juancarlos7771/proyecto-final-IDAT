<?php
include ('../app/config.php');
include ('../layout/sesion.php');

include ('../layout/parte1.php');
include ('../app/controllers/almacen/listado_de_productos.php');
include ('../app/controllers/proveedores/listado_de_proveedores.php');
include ('../app/controllers/compras/listado_de_cotizaciones.php');
?>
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


<?php if (in_array(8, $opciones_permitidas)): ?>    

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0">Cotizaciones</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->


    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-9">
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <?php
                            $contador_de_ventas = 0;
                            foreach ($cotizar_compra as $ventas_dato){
                                $contador_de_ventas = $contador_de_ventas + 1;
                            }
                            ?>
                            <h3 class="card-title"><i class="fa fa-shopping-bag"></i> Cotizacion Nro
                                <input type="text" style="text-align: center" value="<?php echo $contador_de_ventas + 1; ?>" disabled></h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>

                        </div>

                        <div class="card-body">
                        <div class="card-body">
                        <b>Proveedor </b>

                            <button type="button" class="btn btn-primary" data-toggle="modal"
                                    data-target="#modal-buscar_cliente">
                                <i class="fa fa-search"></i>
                                Buscar Proveedor
                            </button>
                            <!-- modal para visualizar datos de los clientes -->
                            <div class="modal fade" id="modal-buscar_cliente">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header" style="background-color: #1d36b6;color: white">
                                            <h4 class="modal-title">Busqueda del Proveedor </h4>
                                            <div style="width: 10px"></div>
                                            
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="table table-responsive">
                                                <table id="example2" class="table table-bordered table-striped table-sm">
                                                    <thead>
                                                    <tr>
                                                        <th><center>Nro</center></th>
                                                        <th><center>Selecionar</center></th>
                                                        <th><center>Nombre del Proveedor</center></th>
                                                        <th><center>Celular</center></th>
                                                        <th><center>Empresa</center></th>
                                                        <th><center>Correo</center></th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                    $contador_de_clientes = 0;
                                                    foreach ($proveedores_datos as $clientes_dato){
                                                        $id_proveedor = $clientes_dato['id_proveedor'];
                                                        $contador_de_clientes = $contador_de_clientes + 1; ?>
                                                        <tr>
                                                            <td><center><?php echo $contador_de_clientes; ?></center></td>
                                                            <td>
                                                                <center>
                                                                    <button id="btn_pasar_cliente<?php echo $id_proveedor;?>" class="btn btn-info">Seleccionar</button>
                                                                    <script>
                                                                        $('#btn_pasar_cliente<?php echo $id_proveedor;?>').click(function () {
                                                                            var id_proveedor = '<?php echo  $clientes_dato['id_proveedor']; ?>';
                                                                            $('#id_proveedor').val(id_proveedor);

                                                                            var nombre_proveedor = '<?php echo  $clientes_dato['nombre_proveedor']; ?>';
                                                                            $('#nombre_proveedor').val(nombre_proveedor);

                                                                            var celular = '<?php echo  $clientes_dato['celular']; ?>';
                                                                            $('#celular').val(celular);

                                                                            var empresa = '<?php echo  $clientes_dato['empresa']; ?>';
                                                                            $('#empresa').val(empresa);

                                                                            var email = '<?php echo  $clientes_dato['email']; ?>';
                                                                            $('#email').val(email);

                                                                            $('#modal-buscar_cliente').modal('toggle');
                                                                        });
                                                                    </script>
                                                                </center>
                                                            </td>
                                                            <td><?php echo $clientes_dato['nombre_proveedor']; ?></td>
                                                            <td><center><?php echo $clientes_dato['celular']; ?></center></td>
                                                            <td><center><?php echo $clientes_dato['empresa']; ?></center></td>
                                                            <td><center><?php echo $clientes_dato['email']; ?></center></td>
                                                        </tr>
                                                        <?php
                                                    }
                                                    ?>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>
                            
                            <br>
                            <br>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="text" id="id_proveedor" hidden>
                                        <label for="">Nombre del Proveedor</label>
                                        <input type="text" class="form-control" id="nombre_proveedor" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Celular del Proveedor</label>
                                        <input type="text" class="form-control" id="celular">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Empresa del Proveedor</label>
                                        <input type="text" class="form-control" id="empresa">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Correo del Proveedor</label>
                                        <input type="text" class="form-control" id="email">
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                            <b>Carrito </b>

                            <button type="button" class="btn btn-primary" data-toggle="modal"
                                    data-target="#modal-buscar_producto">
                                <i class="fa fa-search"></i>
                                Buscar producto
                            </button>
                            <!-- modal para visualizar datos de los proveedor -->
                            <div class="modal fade" id="modal-buscar_producto">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header" style="background-color: #1d36b6;color: white">
                                            <h4 class="modal-title">Busqueda del producto</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="table table-responsive">
                                                <table id="example1" class="table table-bordered table-striped table-sm">
                                                    <thead>
                                                    <tr>
                                                        <th><center>Nro</center></th>
                                                        <th><center>Selecionar</center></th>
                                                        <th><center>Código</center></th>
                                                        <th><center>Categoría</center></th>
                                                        <th><center>Imagen</center></th>
                                                        <th><center>Nombre</center></th>
                                                        <th><center>Descripción</center></th>
                                                        <th><center>Stock</center></th>
                                                        <th><center>Precio compra</center></th>
                                                        <th><center>Precio venta</center></th>
                                                        <th><center>Fecha compra</center></th>
                                                        <th><center>Usuario</center></th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                    $contador = 0;
                                                    foreach ($productos_datos as $productos_dato){
                                                        $id_producto = $productos_dato['id_producto']; ?>
                                                        <tr>
                                                            <td><?php echo $contador = $contador + 1; ?></td>
                                                            <td>
                                                                <button class="btn btn-info" id="btn_selecionar<?php echo $id_producto;?>">
                                                                    Seleccionar
                                                                </button>
                                                                <script>
                                                                    $('#btn_selecionar<?php echo $id_producto;?>').click(function () {

                                                                        var id_producto = "<?php echo $id_producto; ?>";
                                                                        $('#id_producto').val(id_producto);
                                                                        var producto = "<?php echo $productos_dato['nombre'];?>";
                                                                        $('#producto').val(producto);
                                                                        var descripcion = "<?php echo $productos_dato['descripcion'];?>";
                                                                        $('#descripcion').val(descripcion);
                                                                        var precio_venta = "<?php echo $productos_dato['precio_venta'];?>";
                                                                        $('#precio_venta').val(precio_venta);
                                                                        $('#cantidad').focus();



                                                                       // $('#modal-buscar_producto').modal('toggle');

                                                                    });
                                                                </script>
                                                            </td>
                                                            <td><?php echo $productos_dato['codigo'];?></td>
                                                            <td><?php echo $productos_dato['categoria'];?></td>
                                                            <td>
                                                                <img src="<?php echo $URL."/almacen/img_productos/".$productos_dato['imagen'];?>" width="50px" alt="asdf">
                                                            </td>
                                                            <td><?php echo $productos_dato['nombre'];?></td>
                                                            <td><?php echo $productos_dato['descripcion'];?></td>
                                                            <td><?php echo $productos_dato['stock'];?></td>
                                                            <td><?php echo $productos_dato['precio_compra'];?></td>
                                                            <td><?php echo $productos_dato['precio_venta'];?></td>
                                                            <td><?php echo $productos_dato['fecha_ingreso'];?></td>
                                                            <td><?php echo $productos_dato['email'];?></td>
                                                        </tr>
                                                        <?php
                                                    }
                                                    ?>
                                                    </tbody>
                                                    </tfoot>
                                                </table>
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <input type="text" id="id_producto" hidden>
                                                            <label for="">Producto</label>
                                                            <input type="text" id="producto" class="form-control" disabled>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                <button style="float: right" id="btn_registrar_carrito" class="btn btn-primary">Registrar</button>
                                                <div id="respuesta_carrito"></div>
                                                <script>
                                                    $('#btn_registrar_carrito').click(function () {
                                                        var nro_cotizacion = '<?php echo $contador_de_ventas + 1; ?>';
                                                        var id_producto = $('#id_producto').val();
                                                        
                                                        

                                                        if (id_producto == "") {
                                                            alert("Debe llenar los campos...");
                                                                                    
                                                        } else {
                                                            var url = "../app/controllers/compras/registrar_carrito_cotizar.php";
                                                            $.get(url, { nro_cotizacion: nro_cotizacion, id_producto: id_producto}, function (datos) {
                                                                $('#respuesta_carrito').html(datos);
                                                            });
                                                        }
                                                    });
                                                </script>

                                                <br><br>
                                                <div id="mensaje-error"></div>
                                                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                                                <div id="mensaje-error2"></div>
                                                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                                                <div id="mensaje-error3"></div>
                                                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                                         

                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>

                            <br><br>
                            <div class="table-responsive">
                            <table class="table table-bordered table-sm table-hover table-striped">
                                <thead>
                                <tr>
                                    <th style="background-color: #e7e7e7;text-align: center">Nro</th>
                                    <th style="background-color: #e7e7e7;text-align: center">Producto</th>
                                    <th style="background-color: #e7e7e7;text-align: center">Descripcion</th>
                                    <th style="background-color: #e7e7e7;text-align: center">Precio</th>
                                    <th style="background-color: #e7e7e7;text-align: center">Acción</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $contador_de_carrito = 0;
                                $cantidad_total = 0;
                                $precio_unitario_total = 0;
                                $preio_total = 0;

                                $nro_cotizacion = $contador_de_ventas + 1;
                                $sql_carrito = "SELECT *,pro.nombre as nombre_producto, pro.descripcion as descripcion, pro.precio_venta as precio_venta, pro.stock as stock, pro.id_producto as id_producto FROM tb_carrito_cotizar AS carr INNER JOIN tb_almacen as pro ON carr.id_producto = pro.id_producto WHERE nro_cotizacion = '$nro_cotizacion' ORDER BY id_carrito_cotizar ASC ";
                                $query_carrito = $pdo->prepare($sql_carrito);
                                $query_carrito->execute();
                                $carrito_datoss = $query_carrito->fetchAll(PDO::FETCH_ASSOC);
                                foreach ($carrito_datoss as $carrito_dato){
                                    $id_carrito_cotizar = $carrito_dato['id_carrito_cotizar'];
                                    $contador_de_carrito = $contador_de_carrito + 1;
                                    
                                    ?>
                                    <tr>
                                    <td>
                                    <center><?php echo $contador_de_carrito; ?></center>
                                    <input type="text" value="<?php echo $carrito_dato['id_carrito_cotizar']; ?>" id="id_carrito_cotizar<?php echo $contador_de_carrito; ?>" hidden>
                                    <input type="text" value="<?php echo $carrito_dato['id_producto']; ?>" id="id_producto<?php echo $contador_de_carrito; ?>" hidden>
                                    </td>
                                    <td><?php echo $carrito_dato['nombre_producto']; ?></td>
                                    <td><?php echo $carrito_dato['descripcion']; ?></td>
                                    <td>
                                    
                                    <td>
                                    <div class="d-flex justify-content-center">
                                        <!--<button type="button" class="btn btn-primary mx-2 btn-actualizar" data-id="<?php echo $contador_de_carrito; ?>">Actualizar</button>-->
                                        <form action="../app/controllers/compras/borrar_carrito_cotizar.php" method="post">
                                        <input type="hidden" name="id_carrito_cotizar" value="<?php echo $id_carrito_cotizar; ?>">
                                        <button type="submit" class="btn btn-danger mx-2">Borrar</button>
                                        </form>
                                    </div>
                                    </td>

                                    </tr>
                                <?php
                                }
                                ?>

                                </tbody>
                            </table>
                            </div>

                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                            <style>
                            .input-cantidad {
                            width: 60px; /* Ajusta el ancho del campo de entrada según tus necesidades */
                            height: 30px; /* Ajusta la altura del campo de entrada según tus necesidades */
                            font-size: 14px; /* Ajusta el tamaño de la fuente del campo de entrada según tus necesidades */
                            margin: auto; /* Centra horizontalmente el campo de entrada */
                            text-align: center; /* Centra el texto dentro del campo de entrada */
                            }

                            .input-container {
                            display: flex;
                            align-items: center;
                            justify-content: center; /* Centra horizontalmente los elementos dentro del contenedor */
                            width: 100%; /* Ajusta el ancho del contenedor según tus necesidades */
                            padding-right: 10px; /* Ajusta el espaciado derecho del contenedor según tus necesidades */
                            }

                            .table .btn-actualizar,
                            .table .btn-danger {
                            margin-right: 5px; /* Ajusta el espaciado derecho de los botones según tus necesidades */
                            }
                            </style>

                            </div>
                            </div>



                </div>
                <div class="col-md-3">
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fa fa-shopping-basket"></i> Cotizar Productos</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>

                        </div>                                          
                        

                                       

                        
                            <hr>
                            <div class="form-group">
                                <button id="btn_guardar_venta" class="btn btn-primary btn-block">Cotizar</button>
                                <!--<button id="btn_mostrar_valores" class="btn btn-primary btn-block">Guardar venta</button>-->
                            


                                <div id="respuesta_registro_cotizacion"></div>
                                <script>
                                    $('#btn_guardar_venta').click(function () {
                                        var nro_cotizacion = '<?php echo $contador_de_ventas + 1; ?>';
                                        var id_proveedor = $('#id_proveedor').val();


                                        if(id_proveedor==""){
                                            alert("Debe llenar los datos del proveedor");
                                        }else{

                                            guardar_venta();
                                        }


                                        function guardar_venta() {
                                            var url = "../app/controllers/compras/registro_de_cotizacion.php";
                                           
                                            $.post(url, {
                                                nro_cotizacion: nro_cotizacion,
                                                id_proveedor: id_proveedor
                                            }, function (datos) {
                                                $('#respuesta_registro_cotizacion').html(datos);
                                            });
                                        }

                                    });
                                </script>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            
            

            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php include ('../layout/mensajes.php'); ?>
<?php include ('../layout/parte2.php'); ?>



<script>
    $(function () {
        $("#example1").DataTable({
            "pageLength": 5,
            "language": {
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Productos",
                "infoEmpty": "Mostrando 0 a 0 de 0 Productos",
                "infoFiltered": "(Filtrado de _MAX_ total Productos)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Productos",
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
            "responsive": true, "lengthChange": true, "autoWidth": false,

        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });


    $(function () {
        $("#example2").DataTable({
            "pageLength": 5,
            "language": {
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Proveedores",
                "infoEmpty": "Mostrando 0 a 0 de 0 Proveedores",
                "infoFiltered": "(Filtrado de _MAX_ total Proveedores)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Proveedores",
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
            "responsive": true, "lengthChange": true, "autoWidth": false,

        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });
</script>





<?php endif; ?>