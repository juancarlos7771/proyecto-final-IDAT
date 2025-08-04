<?php
include ('../../config.php');

$id_proveedor = $_GET['id_proveedor'];

// URL de la API para eliminar el proveedor
$api_url = 'http://localhost:8060/api/proveedor/borrar/' . $id_proveedor;

// Inicializar el cliente cURL
$ch = curl_init($api_url);

// Configurar las opciones del cliente cURL para el método DELETE
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Ejecutar la solicitud cURL
$response = curl_exec($ch);

// Obtener el código de respuesta HTTP
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// Cerrar la conexión cURL
curl_close($ch);

// Procesar la respuesta (si la API devuelve alguna)
if ($httpCode === 200) {
    // Eliminación exitosa
    session_start();
    $_SESSION['mensaje'] = "Se eliminó al proveedor de manera correcta";
    $_SESSION['icono'] = "success";
    echo '<script>
        $("#modal-update' . $id_proveedor . '").modal("hide");
    </script>';
} else {
    // Error en la eliminación
    session_start();
    $_SESSION['mensaje'] = "Error al eliminar en la base de datos";
    $_SESSION['icono'] = "error";
}

// Redireccionar a la página de proveedores
echo '<script>
    window.location.href = "' . $URL . '/proveedores";
</script>';
exit;
?>
<?php
/*
include ('../../config.php');

$id_proveedor = $_GET['id_proveedor'];

$sentencia = $pdo->prepare("DELETE FROM tb_proveedores WHERE id_proveedor=:id_proveedor ");

$sentencia->bindParam('id_proveedor',$id_proveedor);

if($sentencia->execute()){
    session_start();
    // echo "se registro correctamente";
    $_SESSION['mensaje'] = "Se elimino al proveedor de la manera correcta";
    $_SESSION['icono'] = "success";
    // header('Location: '.$URL.'/categorias/');
    ?>
    <script>
        location.href = "<?php echo $URL;?>/proveedores";
    </script>
    <?php
}else{
    session_start();
    $_SESSION['mensaje'] = "Error no se pudo eliminar en la base de datos";
    $_SESSION['icono'] = "error";
    //  header('Location: '.$URL.'/categorias');
    ?>
    <script>
        location.href = "<?php echo $URL;?>/proveedores";
    </script>
    <?php
}*/
