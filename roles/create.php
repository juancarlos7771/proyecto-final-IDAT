<?php
include ('../app/config.php');
include ('../layout/sesion.php');

include ('../layout/parte1.php');
$opciones = $pdo->query("SELECT * FROM tb_opciones")->fetchAll(PDO::FETCH_ASSOC);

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


<?php if (in_array(5, $opciones_permitidas)): ?> 
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0">Registro de un Rol</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->


    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-5">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Llene los datos con cuidado</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                                </button>
                            </div>

                        </div>

                        <div class="card-body" style="display: block;">
                            <div class="row">
                                <div class="col-md-12">
                                    <form action="../app/controllers/roles/create.php" method="post">
                                        <div class="form-group">
                                            <label for="">Nombre del Rol</label>
                                            <input type="text" name="rol" class="form-control"
                                                   placeholder="Escriba aquí el rol..." required>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Permisos</label>
                                            <div class="checkbox">
                                                <?php foreach ($opciones as $opcion): ?>
                                                <label>
                                                    <input type="checkbox" name="permisos[]" value="<?php echo $opcion['id_opcion']; ?>">
                                                    <?php echo $opcion['nombre_opcion']; ?>
                                                </label>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>

                                        <hr>
                                        <div class="form-group">
                                            <a href="index.php" class="btn btn-secondary">Cancelar</a>
                                            <button type="submit" class="btn btn-primary">Guardar</button>
                                        </div>
                                    </form>
                                </div>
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
<?php endif; ?>