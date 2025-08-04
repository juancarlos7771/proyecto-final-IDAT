<?php
include ('../app/config.php');
include ('../layout/sesion.php');

include ('../layout/parte1.php');
include ('../app/controllers/almacen/listado_de_productos.php');
include ('../app/controllers/proveedores/listado_de_proveedores.php');
include ('../app/controllers/compras/listado_de_ingresos.php');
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
                    <h1 class="m-0">Control de Ingreso de Compras</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->


    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            

            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-primary">
                       

                        <div class="card-body">
                        <div class="card-body">
                        <div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Num</span>
                </div>
                <input type="text" name="numero" class="form-control" placeholder="Número" required>
            </div>
        </div>
    </div>
    </div>
    <div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Fecha</span>
                </div>
                <input type="date" name="fecha" class="form-control" required>
            </div>
        </div>
    </div>
</div>

                        <div class="row">    
                        <div class="col-md-2">
                                                    </div>
                        <div class="col-md-5">
    <div class="form-group">
    <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Proveedor</span>
                </div>
        <div style="display: flex">
            <select name="id_proveedor" id="id_proveedor" class="form-control" required>
                <?php
                foreach ($proveedores_datos as $proveedores_dato) {
                    echo '<option value="' . $proveedores_dato['id_proveedor'] . '">' . $proveedores_dato['nombre_proveedor'] . '</option>';
                }
                ?>
            </select>
            <a href="<?php echo $URL;?>/proveedores" class="btn btn-primary"><i class="fa fa-plus"></i></a>
        </div>
        </div>
    </div>
</div>

<div class="col-md-4">
    <div class="form-group">
    <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Ordenes</span>
                </div>
        <div style="display: flex">
            <select name="id_compra" id="id_compra" class="form-control" required>
                <!-- Opciones de compra se llenarán dinámicamente con JavaScript -->
            </select>
            <button id="agregarProductoBtn" class="btn btn-primary">Agregar </button>
        </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $("#id_proveedor").change(function() {
            var idProveedorSeleccionado = $(this).val();

            // Realizar una petición AJAX para obtener las compras del proveedor
            $.ajax({
                url: '../app/controllers/compras/obtener_compras_por_proveedor.php',
                type: 'GET',
                data: { idProveedor: idProveedorSeleccionado },
                success: function(response) {
                    var compras = JSON.parse(response);
                    actualizarComboBoxCompras(compras);
                }
            });
        });

        function actualizarComboBoxCompras(compras) {
            var opcionesHtml = '';
            compras.forEach(function(compra) {
                opcionesHtml += '<option value="' + compra.id_compra + '">' + compra.id_compra + '</option>';
            });

            $("#id_compra").html(opcionesHtml);
        }

        // Resto de tu código para agregar productos...
    });
</script>

<div class="mx-auto text-center">
    <table id="tablaProductosSeleccionados" class="table">
        <thead>
            <tr>
                <th>Nro.Orden</th>
                <th>Nombre</th>
                <th>Precio Compra</th>
                <th>Cantidad</th>
            </tr>
        </thead>
        <tbody>
            <!-- Aquí se mostrarán los productos seleccionados -->
        </tbody>
    </table>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
    var productosSeleccionados = [];

    $("#agregarProductoBtn").click(function() {
        var idCompraSeleccionada = $("#id_compra").val();

        // Realizar una petición AJAX para obtener el producto
        $.ajax({
            url: '../app/controllers/compras/obtener_producto.php',
            type: 'GET',
            data: { idCompra: idCompraSeleccionada },
            success: function(response) {
                var productos = JSON.parse(response);
                if (productos.length > 0) {
                    productosSeleccionados.push(...productos);

                    // Actualizar la tabla de productos seleccionados
                    actualizarTablaProductos();
                } else {
                    alert("No se encontraron productos correspondientes.");
                }
            }
        });
    });

    function actualizarTablaProductos() {
        var tablaHtml = '';
        productosSeleccionados.forEach(function(producto) {
            tablaHtml += '<tr>';
            tablaHtml += '<td>' + producto.id_compra + '</td>';
            tablaHtml += '<td>' + producto.nombre + '</td>';
            tablaHtml += '<td>' + producto.precio_compra + '</td>';
            tablaHtml += '<td>' + producto.cantidad + '</td>';
            tablaHtml += '</tr>';
        });

        $("#tablaProductosSeleccionados tbody").html(tablaHtml);
    }
});

</script>             
                        </div>
                        <div class="row">
                        <div class="col-md-2">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                        <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Nro.Factura</span>
                </div>
                                                            <input type="number" name="nro_factura" class="form-control" required>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                        <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Fecha Factura</span>
                </div>
                                                            <input type="date" name="fecha_ingreso" class="form-control" required>
                                                        </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                        <div class="form-group">
                                            <a href="index.php" class="btn btn-secondary">Cancelar</a>
                                            <button type="submit" id="btnConfirmarCompra" class="btn btn-primary">Comfirmar Compra</button>
                                            <script>
$(document).ready(function() {
    $("#btnConfirmarCompra").click(function() {
        var num = $("input[name='numero']").val();
        var fecha = $("input[name='fecha']").val();
        var idProveedor = $("#id_proveedor").val();
        var nroFactura = $("input[name='nro_factura']").val();
        var fechaIngreso = $("input[name='fecha_ingreso']").val();
        var idCompras = [];

        $("#tablaProductosSeleccionados tbody tr").each(function() {
            var nroCompra = $(this).find("td:eq(0)").text();
            idCompras.push(nroCompra);
        });

        // Realizar una petición AJAX para enviar los datos al archivo procesar_registro.php
        $.ajax({
            url: '../app/controllers/compras/procesar_registro.php',
            type: 'POST',
            data: {
                num: num,
                fecha: fecha,
                id_proveedor: idProveedor,
                nro_factura: nroFactura,
                fecha_ingreso: fechaIngreso,
                id_compras: idCompras
            },
            success: function(response) {
                // Redireccionar a donde quieras después de guardar los datos
                window.location.reload();
            },
            error: function() {
                window.location.reload();
            }
        });
        idCompras.forEach(function(idCompra) {
    console.log("Enviando id_compra:", idCompra); // Agrega esta línea
    $.ajax({
        url: '../app/controllers/compras/actualizar_stock.php',
        type: 'POST',
        data: { id_compra: idCompra },
        success: function(response) {
            console.log(response.message); // Muestra un mensaje en la consola
        },
        error: function() {
            alert("Hubo un error al actualizar el stock.");
        }
    });
});

    });
});
</script>
<!-- Agrega esto en tu HTML -->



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


<?php endif; ?>