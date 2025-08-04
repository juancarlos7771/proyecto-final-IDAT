<?php
include ('../app/config.php');
include ('../layout/sesion.php');

include ('../layout/parte1.php');

include ('../app/controllers/almacen/listado_de_productos.php');
include ('../app/controllers/proveedores/listado_de_proveedores.php');
include ('../app/controllers/compras/listado_de_compras.php');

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
                    <h1 class="m-0">Registro de una nueva Orden</h1>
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
                   <div class="row">
                       <div class="col-md-12">
                           <div class="card card-primary">
                               <div class="card-header">
                                   <h3 class="card-title">Llene los datos con cuidado</h3>
                                   <div class="card-tools">
                                       <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                                       </button>
                                   </div>

                               </div>

                               <div class="card-body" style="display: block;">
                                   <div style="display: flex">
                                       <h5>Datos del producto </h5>
                                       <div style="width: 20px"></div>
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
                                                                               Selecionar
                                                                           </button>
                                                                           
                                                                           <script>
                                                                               $('#btn_selecionar<?php echo $id_producto;?>').click(function () {


                                                                                   var id_producto = "<?php echo $productos_dato['id_producto'];?>";
                                                                                   $('#id_producto').val(id_producto);

                                                                                   var codigo = "<?php echo $productos_dato['codigo'];?>";
                                                                                   $('#codigo').val(codigo);

                                                                                   var categoria = "<?php echo $productos_dato['categoria'];?>";
                                                                                   $('#categoria').val(categoria);

                                                                                   var nombre = "<?php echo $productos_dato['nombre'];?>";
                                                                                   $('#nombre_producto').val(nombre);

                                                                                   var email = "<?php echo $productos_dato['email'];?>";
                                                                                   $('#usuario_producto').val(email);

                                                                                   var descripcion = "<?php echo $productos_dato['descripcion'];?>";
                                                                                   $('#descripcio_producto').val(descripcion);

                                                                                   var stock = "<?php echo $productos_dato['stock'];?>";
                                                                                   $('#stock').val(stock);
                                                                                   $('#stock_actual').val(stock);

                                                                                   var stock_minimo = "<?php echo $productos_dato['stock_minimo'];?>";
                                                                                   $('#stock_minimo').val(stock_minimo);

                                                                                   var stock_maximo = "<?php echo $productos_dato['stock_maximo'];?>";
                                                                                   $('#stock_maximo').val(stock_maximo);

                                                                                   var precio_compra = "<?php echo $productos_dato['precio_compra'];?>";
                                                                                   $('#precio_compra').val(precio_compra);

                                                                                   var precio_venta = "<?php echo $productos_dato['precio_venta'];?>";
                                                                                   $('#precio_venta').val(precio_venta);

                                                                                   var fecha_ingreso = "<?php echo $productos_dato['fecha_ingreso'];?>";
                                                                                   $('#fecha_ingreso').val(fecha_ingreso);

                                                                                   var ruta_img = "<?php echo $URL.'/almacen/img_productos/'.$productos_dato['imagen'];?>";
                                                                                   $('#img_producto').attr({src: ruta_img });

                                                                                   $('#modal-buscar_producto').modal('toggle');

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
                                                       </div>
                                                   </div>
                                               </div>
                                               <!-- /.modal-content -->
                                           </div>
                                           <!-- /.modal-dialog -->
                                       </div>
                                       <!-- /.modal -->
                                   </div>
                                   

                                   <hr>
                                   <div class="row" style="font-size: 12px">
                                       <div class="col-md-9">
                                           <div class="row">
                                               <div class="col-md-4">
                                                   <div class="form-group">
                                                       <input type="text" id="id_producto" hidden>
                                                       <label for="">Código:</label>
                                                       <input type="text" name="codigo" class="form-control" id="codigo" disabled>
                                                   </div>
                                               </div>
                                               <div class="col-md-4">
                                                   <div class="form-group">
                                                       <label for="">Categoría:</label>
                                                       <div style="display: flex">
                                                           <input type="text" class="form-control" id="categoria" disabled>
                                                       </div>
                                                   </div>
                                               </div>
                                               <div class="col-md-4">
                                                   <div class="form-group">
                                                       <label for="">Nombre del producto:</label>
                                                       <input type="text" name="nombre" id="nombre_producto" class="form-control" disabled>
                                                   </div>
                                               </div>
                                           </div>

                                           <div class="row">
                                               <div class="col-md-4">
                                                   <div class="form-group">
                                                       <label for="">Usuario</label>
                                                       <input type="text" class="form-control" id="usuario_producto" disabled>
                                                   </div>
                                               </div>
                                               <div class="col-md-8">
                                                   <div class="form-group">
                                                       <label for="">Descripción del producto:</label>
                                                       <textarea name="descripcion" id="descripcio_producto" cols="30" rows="2" class="form-control" disabled></textarea>
                                                   </div>
                                               </div>
                                           </div>


                                           <div class="row">
                                               <div class="col-md-2">
                                                   <div class="form-group">
                                                       <label for="">Stock:</label>
                                                       <input type="number" name="stock" id="stock" class="form-control" style="background-color: #fff819" disabled>
                                                   </div>
                                               </div>
                                               <div class="col-md-2">
                                                   <div class="form-group">
                                                       <label for="">Stock mínimo:</label>
                                                       <input type="number" name="stock_minimo" id="stock_minimo" class="form-control" disabled>
                                                   </div>
                                               </div>
                                               <div class="col-md-2">
                                                   <div class="form-group">
                                                       <label for="">Stock máximo:</label>
                                                       <input type="number" name="stock_maximo" id="stock_maximo" class="form-control" disabled>
                                                   </div>
                                               </div>
                                               <div class="col-md-2">
                                                   <div class="form-group">
                                                       <label for="">Precio compra:</label>
                                                       <input type="number" name="precio_compra" id="precio_compra" class="form-control" disabled>
                                                   </div>
                                               </div>
                                               <div class="col-md-2">
                                                   <div class="form-group">
                                                       <label for="">Precio venta:</label>
                                                       <input type="number" name="precio_venta" id="precio_venta" class="form-control" disabled>
                                                   </div>
                                               </div>
                                               <div class="col-md-2">
                                                   <div class="form-group">
                                                       <label for="">Fecha de ingreso:</label>
                                                       <input type="date" name="fecha_ingreso" id="fecha_ingreso" class="form-control" disabled>
                                                   </div>
                                               </div>
                                           </div>


                                       </div>
                                       <div class="col-md-3">
                                           <div class="form-group">
                                               <label for="">Imagen del producto</label>
                                               <center>
                                                   <img src="<?php echo $URL."/almacen/img_productos/".$imagen;?>" id="img_producto" width="50%" alt="">
                                               </center>
                                           </div>
                                       </div>
                                       <script>
                                            // Script jQuery para guardar los datos seleccionados en sessionStorage
                                            $(document).ready(function() {
                                                // Función para guardar los datos en sessionStorage
                                                function guardarDatosEnSessionStorage() {
                                                    sessionStorage.setItem('id_producto', $('#id_producto').val());
                                                    sessionStorage.setItem('codigo', $('#codigo').val());
                                                    sessionStorage.setItem('categoria', $('#categoria').val());
                                                    sessionStorage.setItem('nombre', $('#nombre_producto').val());
                                                    sessionStorage.setItem('usuario', $('#usuario_producto').val());
                                                    sessionStorage.setItem('descripcion', $('#descripcio_producto').val());
                                                    sessionStorage.setItem('stock', $('#stock').val());
                                                    sessionStorage.setItem('stock_minimo', $('#stock_minimo').val());
                                                    sessionStorage.setItem('stock_maximo', $('#stock_maximo').val());
                                                    sessionStorage.setItem('precio_compra', $('#precio_compra').val());
                                                    sessionStorage.setItem('precio_venta', $('#precio_venta').val());
                                                    sessionStorage.setItem('fecha_ingreso', $('#fecha_ingreso').val());
                                                    sessionStorage.setItem('imagen_url', $('#img_producto').attr('src'));
                                                }

                                                // Función para cargar los datos desde sessionStorage a los campos de texto
                                                function cargarDatosDesdeSessionStorage() {
                                                    $('#id_producto').val(sessionStorage.getItem('id_producto'));
                                                    $('#codigo').val(sessionStorage.getItem('codigo'));
                                                    $('#categoria').val(sessionStorage.getItem('categoria'));
                                                    $('#nombre_producto').val(sessionStorage.getItem('nombre'));
                                                    $('#usuario_producto').val(sessionStorage.getItem('usuario'));
                                                    $('#descripcio_producto').val(sessionStorage.getItem('descripcion'));
                                                    $('#stock').val(sessionStorage.getItem('stock'));
                                                    $('#stock_minimo').val(sessionStorage.getItem('stock_minimo'));
                                                    $('#stock_maximo').val(sessionStorage.getItem('stock_maximo'));
                                                    $('#precio_compra').val(sessionStorage.getItem('precio_compra'));
                                                    $('#precio_venta').val(sessionStorage.getItem('precio_venta'));
                                                    $('#fecha_ingreso').val(sessionStorage.getItem('fecha_ingreso'));
                                                    $('#img_producto').attr('src', sessionStorage.getItem('imagen_url'));
                                                }

                                                // Guardar los datos en sessionStorage cuando se haga clic en el botón "Seleccionar"
                                                $('[id^="btn_selecionar"]').click(function () {
                                                    guardarDatosEnSessionStorage();
                                                });

                                                // Cargar los datos desde sessionStorage al cargar la página
                                                cargarDatosDesdeSessionStorage();
                                            });
                                        </script>


                                       <form method="post" >
                                       <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="">ID:</label>
                                                <input type="number" name="id_productov" id="id_productov" class="form-control" readonly>
                                                <!-- Aquí añadimos el input oculto para id_producto -->
                                                <input type="hidden" name="id_producto" id="id_producto" value="">
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Guardar</button>
                                        
                                        </form>
  
                                               <script>
                                                // Función para obtener el ID del producto seleccionado y mostrarlo automáticamente
                                                function obtenerIdProductoSeleccionado() {
                                                    var id_producto = $('#id_producto').val();
                                                    $('#id_productov').val(id_producto);
                                                }

                                                // Cuando se seleccione un producto en el modal, llamamos a la función para mostrar el ID
                                                $('#modal-buscar_producto').on('hidden.bs.modal', function () {
                                                    obtenerIdProductoSeleccionado();
                                                });

                                                 // Evento submit del formulario
                                                $('form').submit(function () {
                                                    obtenerIdProductoSeleccionado();
                                                });
                                                
                                                                                            

                                                
                                            </script>
                                           
                                            

                    
                                                                           
                                   </div>

                                   <hr>
                                   
                                   <div style="display: flex">
                                       <h5>Datos del proveedor </h5>
                                       
                                       <div style="width: 20px"></div>
                                       <button type="button" class="btn btn-primary" data-toggle="modal"
                                               data-target="#modal-buscar_proveedor">
                                           <i class="fa fa-search"></i>
                                           Buscar proveedor
                                       </button>


                                       
                                       <!-- modal para visualizar datos de los proveedor -->
                                       <div class="modal fade" id="modal-buscar_proveedor">
                                           <div class="modal-dialog modal-lg">
                                               <div class="modal-content">
                                                   <div class="modal-header" style="background-color: #1d36b6;color: white">
                                                       <h4 class="modal-title">Busqueda de proveedor</h4>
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
                                                                   <th><center>Nombre del proveedor</center></th>
                                                                   <th><center>Celular</center></th>
                                                                   <th><center>Teléfono</center></th>
                                                                   <th><center>Empresa</center></th>
                                                                   <th><center>Email</center></th>
                                                                   <th><center>Dirección</center></th>
                                                               </tr>
                                                               </thead>
                                                               <tbody>
                                                                
                                                               <?php
                                                               if ($_SERVER["REQUEST_METHOD"] == "POST") {
                                                                // Verificamos si el campo id_producto está presente en los datos enviados
                                                                if (isset($_POST['id_productov'])) {
                                                                    $id_producto = $_POST['id_productov'];
                                                            
                                                                    $sql_proveedores = "SELECT p.* FROM tb_proveedores p
                                                                                       INNER JOIN tb_producto_proveedor pp ON p.id_proveedor = pp.id_proveedor
                                                                                       WHERE pp.id_producto = :id_producto";
                                       
                                           // Preparar la consulta
                                           $query_proveedores = $pdo->prepare($sql_proveedores);
                                       
                                           // Asignar el valor del parámetro :id_producto
                                           $query_proveedores->bindParam(':id_producto', $id_producto, PDO::PARAM_INT);
                                       
                                           // Ejecutar la consulta
                                           $query_proveedores->execute();
                                       
                                           // Obtener los datos de los proveedores
                                           $proveedores_datoss = $query_proveedores->fetchAll(PDO::FETCH_ASSOC);
                                       
                                                               $contador = 0;
                                                               foreach ($proveedores_datoss as $proveedores_dato){
                                                                   $id_proveedor = $proveedores_dato['id_proveedor'];
                                                                   $nombre_proveedor = $proveedores_dato['nombre_proveedor']; ?>
                                                                   <tr>
                                                                       <td><center><?php echo $contador = $contador + 1;?></center></td>
                                                                       <td>
                                                                           <button class="btn btn-info" id="btn_selecionar_proveedor<?php echo $id_proveedor;?>">
                                                                               Selecionar
                                                                           </button>
                                                                           <script>
                                                                               $('#btn_selecionar_proveedor<?php echo $id_proveedor;?>').click(function () {

                                                                                   var id_proveedor = '<?php echo $id_proveedor; ?>';
                                                                                   $('#id_proveedor').val(id_proveedor);

                                                                                   var nombre_proveedor = '<?php echo $nombre_proveedor; ?>';
                                                                                   $('#nombre_proveedor').val(nombre_proveedor);

                                                                                   var celular_proveedor = '<?php echo $proveedores_dato['celular']; ?>';
                                                                                   $('#celular').val(celular_proveedor);

                                                                                   var telefono_proveedor = '<?php echo $proveedores_dato['telefono']; ?>';
                                                                                   $('#telefono').val(telefono_proveedor);

                                                                                   var empresa_proveedor = '<?php echo $proveedores_dato['empresa']; ?>';
                                                                                   $('#empresa').val(empresa_proveedor);

                                                                                   var email_proveedor = '<?php echo $proveedores_dato['email']; ?>';
                                                                                   $('#email').val(email_proveedor);

                                                                                   var direccion_proveedor = '<?php echo $proveedores_dato['direccion']; ?>';
                                                                                   $('#direccion').val(direccion_proveedor);

                                                                                   $('#modal-buscar_proveedor').modal('toggle');

                                                                               });
                                                                           </script>
                                                                       </td>
                                                                       <td><?php echo $nombre_proveedor;?></td>
                                                                       <td>
                                                                           <a href="https://wa.me/51<?php echo $proveedores_dato['celular'];?>" target="_blank" class="btn btn-success">
                                                                               <i class="fa fa-phone"></i>
                                                                               <?php echo $proveedores_dato['celular'];?>
                                                                           </a>
                                                                       </td>
                                                                       <td><?php echo $proveedores_dato['telefono'];?></td>
                                                                       <td><?php echo $proveedores_dato['empresa'];?></td>
                                                                       <td><?php echo $proveedores_dato['email'];?></td>
                                                                       <td><?php echo $proveedores_dato['direccion'];?></td>
                                                                   </tr>
                                                                   <?php
                                                               }}}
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
                                       <!-- /.modal -->
                                   </div>

                                   <hr>

                                   <div class="container-fluid" style="font-size: 12px">
                                       <div class="row">
                                           <div class="col-md-4">
                                               <div class="form-group">
                                                   <input type="text" id="id_proveedor" hidden>
                                                   <label for="">Nombre del proveedor </label>
                                                   <input type="text" id="nombre_proveedor" class="form-control" disabled>
                                               </div>
                                           </div>
                                           <div class="col-md-4">
                                               <div class="form-group">
                                                   <label for="">Celular</label>
                                                   <input type="number" id="celular" class="form-control" disabled>
                                               </div>
                                           </div>
                                           <div class="col-md-4">
                                               <div class="form-group">
                                                   <label for="">Teléfono</label>
                                                   <input type="number" id="telefono" class="form-control" disabled>
                                               </div>
                                           </div>
                                       </div>

                                       <div class="row">
                                           <div class="col-md-4">
                                               <div class="form-group">
                                                   <label for="">Empresa </label>
                                                   <input type="text" id="empresa" class="form-control" disabled>

                                               </div>
                                           </div>
                                           <div class="col-md-4">
                                               <div class="form-group">
                                                   <label for="">Email</label>
                                                   <input type="email" id="email" class="form-control" disabled>
                                               </div>
                                           </div>
                                           <div class="col-md-4">
                                               <div class="form-group">
                                                   <label for="">Dirección</label>
                                                   <textarea name="" id="direccion" cols="30" rows="3" class="form-control" disabled></textarea>
                                               </div>
                                           </div>
                                       </div>

                                   </div>

                               </div>

                           </div>
                       </div>
                   </div>
               </div>
               <div class="col-md-3">

                   <div class="row">
                       <div class="col-md-12">
                           <div class="card card-outline card-primary">
                               <div class="card-header">
                                   <h3 class="card-title">Detalle de la compra</h3>
                                   <div class="card-tools">
                                       <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                           <i class="fas fa-minus"></i>
                                       </button>
                                   </div>

                               </div>

                               <div class="card-body">
                                   <div class="row">
                                       <div class="col-md-12">
                                           <div class="form-group">
                                               <?php
                                               $contador_de_compras = 1;
                                               foreach ($compras_datos as $compras_dato) {
                                                   $contador_de_compras = $contador_de_compras + 1;
                                               }
                                               ?>
                                               <label for="">Número de la Orden</label>
                                               <input type="text" value="<?php echo $contador_de_compras; ?>" style="text-align: center" class="form-control" disabled>
                                               <input type="text" value="<?php echo $contador_de_compras; ?>" id="nro_compra" hidden>
                                           </div>
                                       </div>

                                       <div class="col-md-12">
                                           <div class="form-group">
                                               <label for="">Fecha de la Orden</label>
                                               <input type="date" class="form-control" id="fecha_compra" required>
                                           </div>
                                       </div>

                                       <div class="col-md-12">
                                           <div class="form-group">
                                               <label for="">Orden estado</label>
                                               <input type="text" class="form-control" id="comprobante" value="true" readonly required>
                                           </div>
                                       </div>

                                       <div class="col-md-12">
                                           <div class="form-group">
                                               <label for="">Precio de la Compra</label>
                                               <input type="text" class="form-control" id="precio_compra_controlador" style="text-align: center" disabled>
                                           </div>
                                       </div>

                                       <div class="col-md-6">
                                           <div class="form-group">
                                               <label for="">Stock actual</label>
                                               <input type="text" style="background-color: #fff819;text-align: center" id="stock_actual" class="form-control" disabled>
                                           </div>
                                       </div>
                                       <script>
                                            // Función para mostrar el mismo valor del campo "Stock" en el campo "Stock actual"
                                            function mostrarStockActual() {
                                                var stock_actual = $('#stock').val(); // Obtenemos el valor del campo "Stock"
                                                $('#stock_actual').val(stock_actual); // Mostramos el mismo valor en el campo "Stock actual"
                                            }

                                            // Llamar a la función para mostrar el valor del campo "Stock" en el campo "Stock actual" al cargar la página
                                            $(document).ready(function() {
                                                mostrarStockActual();
                                            });

                                            // Mostrar el valor del campo "Stock" en el campo "Stock actual" cuando se cambie el valor del campo "Stock"
                                            $('#stock').change(function() {
                                                mostrarStockActual();
                                            });
                                        </script>
                                       
                                       <div class="col-md-6">
                                           <div class="form-group">
                                               <label for="">Stock Total</label>
                                               <input type="text" style="text-align: center" id="stock_total" class="form-control" disabled>
                                           </div>
                                       </div>
                                       <div class="col-md-12">
                                           <div class="form-group">
                                               <label for="">Cantidad de la Orden</label>
                                               <input type="number" id="cantidad_compra" style="text-align: center" class="form-control" required>
                                           </div>
                                           <script>
                                               $('#cantidad_compra').keyup(function () {
                                                   //alert('estamos presionando el input');
                                                   var stock_actual = $('#stock_actual').val();
                                                   var stock_compra = $('#cantidad_compra').val();
                                                   var precio_compra = $('#precio_compra').val();

                                                   var totalc = parseInt(stock_compra)*parseInt(precio_compra);
                                                   $('#precio_compra_controlador').val(totalc);

                                                   var total = parseInt(stock_actual)+ parseInt(stock_compra);
                                                   $('#stock_total').val(total);

                                               });
                                           </script>
                                       </div>


                                       <div class="col-md-12">
                                           <div class="form-group">
                                               <label for="">Usuario</label>
                                               <input type="text" class="form-control" value="<?php echo $email_sesion; ?>" disabled>
                                           </div>
                                       </div>
                                   </div>
                                   <hr>

                                   <div class="col-md-12">
                                       <div class="form-group">
                                           <button class="btn btn-primary btn-block" id="btn_guardar_compra">Guardar compra</button>
                                       </div>
                                   </div>
                                   <script>
                                       $('#btn_guardar_compra').click(function () {

                                           var id_producto = $('#id_producto').val();
                                           var nro_compra = $('#nro_compra').val();
                                           var fecha_compra = $('#fecha_compra').val();
                                           var id_proveedor = $('#id_proveedor').val();
                                           var comprobante = $('#comprobante').val();
                                           var id_usuario = '<?php echo $id_usuario_sesion;?>';
                                           var precio_compra = $('#precio_compra_controlador').val();
                                           var cantidad_compra = $('#cantidad_compra').val();

                                           var stock_total = $('#stock_total').val();

                                           if(id_producto == ""){
                                               $('#id_producto').focus();
                                               alert("Debe llenar todos los campos");
                                           }else if(fecha_compra == ""){
                                               $('#fecha_compra').focus();
                                               alert("Debe llenar todos los campos");
                                           }else if(comprobante == ""){
                                               $('#comprobante').focus();
                                               alert("Debe llenar todos los campos");
                                           }else if (isNaN(precio_compra) || precio_compra <= 0){
                                               $('#precio_compra_controlador').focus();
                                               alert("Debe llenar todos los campos");
                                           }else if( cantidad_compra == ""){
                                               $('#cantidad_compra').focus();
                                               alert("Debe llenar todos los campos");
                                           }
                                           else{
                                               var url = "../app/controllers/compras/create.php";
                                               $.get(url,{id_producto:id_producto,nro_compra:nro_compra,fecha_compra:fecha_compra,id_proveedor:id_proveedor,comprobante:comprobante,id_usuario:id_usuario,precio_compra:precio_compra,cantidad_compra:cantidad_compra,stock_total:stock_total},function (datos) {
                                                   $('#respuesta_create').html(datos);
                                               });
                                           }

                                       });
                                   </script>
                               </div>

                           </div>

                       </div>

                       <div id="respuesta_create"></div>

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
