<?php
include ('../app/config.php');
include ('../layout/sesion.php');

include ('../layout/parte1.php');
include ('../app/controllers/ventas/listado_de_ventas.php');
include ('../app/controllers/almacen/listado_de_productos.php');
include ('../app/controllers/clientes/listado_de_clientes.php');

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


<?php if (in_array(1, $opciones_permitidas)): ?>    

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0">Ventas</h1>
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
                            foreach ($ventas_datos as $ventas_dato){
                                $contador_de_ventas = $contador_de_ventas + 1;
                            }
                            ?>
                            <h3 class="card-title"><i class="fa fa-shopping-bag"></i> Venta Nro
                                <input type="text" style="text-align: center" value="<?php echo $contador_de_ventas + 1; ?>" disabled></h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>

                        </div>

                        <div class="card-body">
                        <div class="card-body">
                        <b>Cliente </b>

                            <button type="button" class="btn btn-primary" data-toggle="modal"
                                    data-target="#modal-buscar_cliente">
                                <i class="fa fa-search"></i>
                                Buscar cliente
                            </button>
                            <!-- modal para visualizar datos de los clientes -->
                            <div class="modal fade" id="modal-buscar_cliente">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header" style="background-color: #1d36b6;color: white">
                                            <h4 class="modal-title">Busqueda del cliente </h4>
                                            <div style="width: 10px"></div>
                                            <button type="button" class="btn btn-warning" data-toggle="modal"
                                                    data-target="#modal-agregar_cliente">
                                                <i class="fa fa-users"></i>
                                                agregar nuevo cliente
                                            </button>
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
                                                        <th><center>Nombre del cliente</center></th>
                                                        <th><center>DNI</center></th>
                                                        <th><center>Celular</center></th>
                                                        <th><center>Correo</center></th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                    $contador_de_clientes = 0;
                                                    foreach ($clientes_datos as $clientes_dato){
                                                        $id_cliente = $clientes_dato['id_cliente'];
                                                        $contador_de_clientes = $contador_de_clientes + 1; ?>
                                                        <tr>
                                                            <td><center><?php echo $contador_de_clientes; ?></center></td>
                                                            <td>
                                                                <center>
                                                                    <button id="btn_pasar_cliente<?php echo $id_cliente;?>" class="btn btn-info">Seleccionar</button>
                                                                    <script>
                                                                        $('#btn_pasar_cliente<?php echo $id_cliente;?>').click(function () {
                                                                            var id_cliente = '<?php echo  $clientes_dato['id_cliente']; ?>';
                                                                            $('#id_cliente').val(id_cliente);

                                                                            var nombre_cliente = '<?php echo  $clientes_dato['nombre_cliente']; ?>';
                                                                            $('#nombre_cliente').val(nombre_cliente);

                                                                            var nit_ci_cliente = '<?php echo  $clientes_dato['nit_ci_cliente']; ?>';
                                                                            $('#nit_ci_cliente').val(nit_ci_cliente);

                                                                            var celular_cliente = '<?php echo  $clientes_dato['celular_cliente']; ?>';
                                                                            $('#celular_cliente').val(celular_cliente);

                                                                            var email_cliente = '<?php echo  $clientes_dato['email_cliente']; ?>';
                                                                            $('#email_cliente').val(email_cliente);

                                                                            $('#modal-buscar_cliente').modal('toggle');
                                                                        });
                                                                    </script>
                                                                </center>
                                                            </td>
                                                            <td><?php echo $clientes_dato['nombre_cliente']; ?></td>
                                                            <td><center><?php echo $clientes_dato['nit_ci_cliente']; ?></center></td>
                                                            <td><center><?php echo $clientes_dato['celular_cliente']; ?></center></td>
                                                            <td><center><?php echo $clientes_dato['email_cliente']; ?></center></td>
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
                                        <input type="text" id="id_cliente" hidden>
                                        <label for="">Nombre del cliente</label>
                                        <input type="text" class="form-control" id="nombre_cliente" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">DNI del cliente</label>
                                        <input type="text" class="form-control" id="nit_ci_cliente">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Celular del cliente</label>
                                        <input type="text" class="form-control" id="celular_cliente">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Correo del cliente</label>
                                        <input type="text" class="form-control" id="email_cliente">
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
                                                    <div class="col-md-5">
                                                        <div class="form-group">
                                                            <label for="">Descripcion</label>
                                                            <input type="text" id="descripcion" class="form-control" disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label for="">Cantidad</label>
                                                            <input type="text" id="cantidad" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label for="">Precio Unitario</label>
                                                            <input type="text" id="precio_venta" class="form-control" disabled>
                                                        </div>
                                                    </div>
                                                </div>
                                                <button style="float: right" id="btn_registrar_carrito" class="btn btn-primary">Registrar</button>
                                                <div id="respuesta_carrito"></div>
                                                <script>
                                                    $('#btn_registrar_carrito').click(function () {
                                                        var nro_venta = '<?php echo $contador_de_ventas + 1; ?>';
                                                        var id_producto = $('#id_producto').val();
                                                        var cantidad = $('#cantidad').val();
                                                        

                                                        if (id_producto == "") {
                                                            alert("Debe llenar los campos...");
                                                        } else if (cantidad == "") {
                                                            alert("Debe llenar la cantidad del producto...");                             
                                                        } else {
                                                            var url = "../app/controllers/ventas/registrar_carrito.php";
                                                            $.get(url, { nro_venta: nro_venta, id_producto: id_producto, cantidad: cantidad }, function (datos) {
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
                                    <th style="background-color: #e7e7e7;text-align: center">Cantidad</th>
                                    <th style="background-color: #e7e7e7;text-align: center">Precio Unitario</th>
                                    <th style="background-color: #e7e7e7;text-align: center">Precio SubTotal</th>
                                    <th style="background-color: #e7e7e7;text-align: center">Acción</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $contador_de_carrito = 0;
                                $cantidad_total = 0;
                                $precio_unitario_total = 0;
                                $preio_total = 0;

                                $nro_venta = $contador_de_ventas + 1;
                                $sql_carrito = "SELECT *,pro.nombre as nombre_producto, pro.descripcion as descripcion, pro.precio_venta as precio_venta, pro.stock as stock, pro.id_producto as id_producto FROM tb_carrito AS carr INNER JOIN tb_almacen as pro ON carr.id_producto = pro.id_producto WHERE nro_venta = '$nro_venta' ORDER BY id_carrito ASC ";
                                $query_carrito = $pdo->prepare($sql_carrito);
                                $query_carrito->execute();
                                $carrito_datos = $query_carrito->fetchAll(PDO::FETCH_ASSOC);
                                foreach ($carrito_datos as $carrito_dato){
                                    $id_carrito = $carrito_dato['id_carrito'];
                                    $contador_de_carrito = $contador_de_carrito + 1;
                                    $cantidad_total = $cantidad_total + $carrito_dato['cantidad'];
                                    $precio_unitario_total = $precio_unitario_total + floatval($carrito_dato['precio_venta']);
                                    ?>
                                    <tr>
                                    <td>
                                    <center><?php echo $contador_de_carrito; ?></center>
                                    <input type="text" value="<?php echo $carrito_dato['id_carrito']; ?>" id="id_carrito<?php echo $contador_de_carrito; ?>" hidden>
                                    <input type="text" value="<?php echo $carrito_dato['id_producto']; ?>" id="id_producto<?php echo $contador_de_carrito; ?>" hidden>
                                    </td>
                                    <td><?php echo $carrito_dato['nombre_producto']; ?></td>
                                    <td><?php echo $carrito_dato['descripcion']; ?></td>
                                    <td>
                                    <div class="text-center">
                                        <input type="text" id="cantidad_carrito<?php echo $contador_de_carrito; ?>" value="<?php echo $carrito_dato['cantidad']; ?>" class="form-control input-cantidad text-center" data-id="<?php echo $contador_de_carrito; ?>">
                                    </div>
                                    <input type="text" value="<?php echo $carrito_dato['stock']; ?>" id="stock_de_inventario<?php echo $contador_de_carrito; ?>" hidden>
                                    </td>


                                    <td><center><?php echo $carrito_dato['precio_venta'];?></center></td>
                                    <td>
                                        <center>
                                        <?php
                                        $cantidad = floatval($carrito_dato['cantidad']);
                                        $precio_venta = floatval($carrito_dato['precio_venta']);
                                        echo $subtotal = $cantidad * $precio_venta;
                                        $preio_total = $preio_total + $subtotal;
                                        ?>
                                        </center>
                                    </td>
                                    <td>
                                    <div class="d-flex justify-content-center">
                                        <!--<button type="button" class="btn btn-primary mx-2 btn-actualizar" data-id="<?php echo $contador_de_carrito; ?>">Actualizar</button>-->
                                        <form action="../app/controllers/ventas/borrar_carrito.php" method="post">
                                        <input type="hidden" name="id_carrito" value="<?php echo $id_carrito; ?>">
                                        <button type="submit" class="btn btn-danger mx-2">Borrar</button>
                                        </form>
                                    </div>
                                    </td>

                                    </tr>
                                <?php
                                }
                                ?>
                                <tr>
                                    <th colspan="3" style="background-color: #e7e7e7;text-align: right">Total</th>
                                    <th><center><?php echo $cantidad_total; ?></center></th>
                                    <th><center><?php echo $precio_unitario_total; ?></center></th>
                                    <th ><center><?php echo $preio_total; ?></center></th>
                                </tr>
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



                            <script>
                            $(document).ready(function() {
                                // Manejar evento blur en el campo de entrada de cantidad
                                $('.input-cantidad').on('blur', function() {
                                    var resta = $(this).data('id'); // Obtener el valor del atributo data-id: para jalar la cantidad y id_carrito
                                    var nuevaCantidad = $(this).val();
                                    var idCarrito = $('#id_carrito' + resta).val();

                                    if (nuevaCantidad == "") {
                                        alert("Debe ingresar una cantidad válida.");
                                    } else {
                                        var url = "../app/controllers/ventas/actualizar_carrito.php";
                                        $.post(url, { id_carrito: idCarrito, nueva_cantidad: nuevaCantidad }, function(response) {
                                            alert(response);
                                            location.reload(); // Recargar la página
                                            // Si la actualización fue exitosa, puedes realizar alguna acción adicional aquí
                                        });
                                    }
                                    console.log('ID del carrito:', idCarrito);
                                });
                            });


                            
                            </script>

                            </div>
                            </div>



                </div>
                <div class="col-md-3">
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fa fa-shopping-basket"></i> Registrar venta</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>

                        </div>                                          
                        

                        <div class="card-body">
                            <div class="form-group">
                                <label class="col-form-label p-0" for="selCategoriaReg">
                                        <i class="fas fa-money-bill-alt fs-6"></i>
                                        <label class="small">Tipo Pago</label><span class="text-danger" >*</span>
                                    </label>

                                    <select class="form-select form-select-sm" name="tipo_pago" id="selTipoPago" aria-label=".form-select-sm example">
                                        <option value="1" data-text="Efectivo" selected="true">Efectivo</option>
                                        <option value="2" data-text="Yape">Yape</option>
                                        <option value="3" data-text="Plin">Plin</option>
                                    </select>

                            </div>


                            <div class="form-group">
                                <label for="">Monto a cancelar</label>
                                <input type="text" class="form-control" id="total_a_cancelar" style="text-align: center"
                                       value="<?php echo $preio_total; ?>" disabled>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="total_pagado">Total pagado</label>
                                        <input type="text" class="form-control" id="total_pagado">
                                        <span id="mensaje-error5" style="color: red;"></span>
                                        <script>
                                            $('#total_pagado').keyup(function () {
                                                var total_a_cancelar = parseFloat($('#total_a_cancelar').val());
                                                var total_pagado = parseFloat($('#total_pagado').val());                              
                                                var cambio = total_pagado - total_a_cancelar;
                                                $('#cambio').val(cambio);
                                            });
                                        </script>
                                    </div>
                                </div>
                            
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Cambio</label>
                                        <input type="text" class="form-control" id="cambio" disabled>
                                    </div>
                                </div>
                                <div id="mensaje-error4"></div>
                                 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                                 <div id="mensaje-error5"></div>
                                 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                                 <div class="col-md-7">
                                <span>OPE. GRAVADAS</span>
                            </div>
                            <div class="col-md-5 text-right">
                                S./ <span class="" id="">0.00</span>
                            </div>

                            <div class="col-md-7">
                                <span>OPE. INAFECTAS</span>
                            </div>
                            <div class="col-md-5 text-right">
                                S./ <span class="" id="">0.00</span>
                            </div>

                            <div class="col-md-7">
                                <span>OPE. EXONERADAS</span>
                            </div>
                            <div class="col-md-5 text-right">
                                S./ <span class="" id="">0.00</span>
                            </div>

                            <div class="col-md-7">
                                <span>IGV (18%)</span>
                            </div>
                            <div class="col-md-5 text-right">
                                S./ <span class="" id="boleta_igv">0.00</span>
                            </div>

                            <div class="col-md-7">
                                <span>SUBTOTAL</span>
                            </div>
                            <div class="col-md-5 text-right">
                                S./ <span class="" id="boleta_subtotal">0.00</span>
                            </div>

                            <div class="col-md-7">
                                <span>TOTAL</span>
                            </div>
                            <div class="col-md-5 text-right">
                                S./ <span class="" id="boleta_total">0.00</span>
                            </div>                
                                 
                            </div>
                            <script>
                                    $(document).ready(function() {
                                        // Obtener el monto a cancelar
                                        var montoCancelar = parseFloat($('#total_a_cancelar').val());

                                        // Calcular el IGV
                                        var igv = 0.18 * montoCancelar;
                                        $('#boleta_igv').text(igv.toFixed(2));

                                        // Calcular el subtotal
                                        var subtotal = montoCancelar - igv;
                                        $('#boleta_subtotal').text(subtotal.toFixed(2));

                                        // Mostrar el monto a cancelar en el total
                                        $('#boleta_total').text(montoCancelar.toFixed(2));
                                    });
                            </script>                        

                        
                            <hr>
                            <div class="form-group">
                                <button id="btn_guardar_venta" class="btn btn-primary btn-block">Guardar venta</button>
                                <!--<button id="btn_mostrar_valores" class="btn btn-primary btn-block">Guardar venta</button>-->
                                <script>
                                    $(document).ready(function() {
                                        $('#btn_mostrar_valores').click(function() {
                                            var i = 1;
                                                                                var n = '<?php echo $contador_de_carrito; ?>';

                                                                                for ( i = 1; i <= n ; i++){

                                                                                    var a = '#stock_de_inventario'+i;
                                                                                    var stock_de_inventario = $(a).val();

                                                                                    var b = '#cantidad_carrito'+i;
                                                                                    var cantidad_carrito = $(b).val();

                                                                                    var c = '#id_producto'+i;
                                                                                    var id_producto = $(c).val();

                                                                                    var d = '#id_carrito'+i;
                                                                                    var id_carrito = $(d).val();

                                                                                    var stock_calculado = parseFloat(stock_de_inventario - cantidad_carrito);

                                            console.log('Stock de inventario:', stock_de_inventario);
                                            console.log('Cantidad del carrito:', cantidad_carrito);
                                            console.log('ID del producto:', id_producto);
                                            console.log('ID del cal:', stock_calculado);
                                            console.log('ID del car:', id_carrito);
                                        }
                                        });
                                    });
                                    </script>


                                <div id="respuesta_registro_venta"></div>
                                <script>
                                    $('#btn_guardar_venta').click(function () {
                                        var nro_venta = '<?php echo $contador_de_ventas + 1; ?>';
                                        var id_cliente = $('#id_cliente').val();
                                        var total_a_cancelar = $('#total_a_cancelar').val();
                                        var total_pagado = $('#total_pagado').val();

                                        if(id_cliente==""){
                                            alert("Debe llenar los datos del cliente");
                                        }else{

                                            actualizar_stock();
                                            guardar_venta();
                                        }

                                        function actualizar_stock() {

                                            var i = 1;
                                            var n = '<?php echo $contador_de_carrito; ?>';

                                            for ( i = 1; i <= n ; i++){

                                                var a = '#stock_de_inventario'+i;
                                                var stock_de_inventario = $(a).val();

                                                var b = '#cantidad_carrito'+i;
                                                var cantidad_carrito = $(b).val();

                                                var c = '#id_producto'+i;
                                                var id_producto = $(c).val();

                                                var stock_calculado = parseFloat(stock_de_inventario - cantidad_carrito);

                                               //alert(id_producto+" - "+ stock_de_inventario +" - "+ cantidad_carrito +" - "+stock_calculado);

                                                var url2 = "../app/controllers/ventas/actualizar_stock.php";
                                                $.get(url2,{id_producto:id_producto,stock_calculado:stock_calculado},function (datos) {

                                                });

                                            }

                                        }

                                        function guardar_venta() {
                                            var url = "../app/controllers/ventas/registro_de_ventas.php";
                                            var tipo_pago = $('#selTipoPago').val(); // Obtener el valor seleccionado del select
                                            $.post(url, {
                                                nro_venta: nro_venta,
                                                id_cliente: id_cliente,
                                                total_a_cancelar: total_a_cancelar,
                                                total_pagado: total_pagado,
                                                tipo_pago: tipo_pago // Agregar el valor del select al objeto de datos enviado al controlador
                                            }, function (datos) {
                                                $('#respuesta_registro_venta').html(datos);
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
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Clientes",
                "infoEmpty": "Mostrando 0 a 0 de 0 Clientes",
                "infoFiltered": "(Filtrado de _MAX_ total Clientes)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Clientes",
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



<!-- modal para visualizar el formulario para agregar clientes -->
<div class="modal fade" id="modal-agregar_cliente">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #b6900c;color: white">
                <h4 class="modal-title">Nuevo cliente </h4>
                <div style="width: 10px"></div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="../app/controllers/clientes/guardar_clientes.php" method="post" >
                    <div class="form-group">
                        <label for="">Nombre del cliente</label>
                        <input type="text" name="nombre_cliente" id="nombre_cliente" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="">DNI del cliente</label>
                        <input type="text" name="nit_ci_cliente" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="">Celular del cliente</label>
                        <input type="text" name="celular_cliente" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="">Correo del cliente</label>
                        <input type="email" name="email_cliente" class="form-control">
                    </div>
                    <hr>
                    <div class="form-group">
                        <button type="submit" class="btn btn-warning btn-block">Guardar cliente</button>
                    </div>
                </form>
            </div>

        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<?php endif; ?>