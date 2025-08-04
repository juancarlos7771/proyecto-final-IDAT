<?php
include ('../../config.php');

$nro_cotizacion = $_POST['nro_cotizacion'];
$id_proveedor = $_POST['id_proveedor'];




$pdo->beginTransaction();
$sentencia = $pdo->prepare("INSERT INTO tb_cotizar (nro_cotizacion, id_proveedor, fyh_creacion) 
VALUES (:nro_cotizacion, :id_proveedor, :fyh_creacion)");

$sentencia->bindParam(':nro_cotizacion', $nro_cotizacion);
$sentencia->bindParam(':id_proveedor', $id_proveedor);
$sentencia->bindParam(':fyh_creacion', $fechaHora);


if ($sentencia->execute()) {
    $pdo->commit();
    
    // Obtener el ID de la última venta registrada
    $query_ultima_venta = $pdo->query("SELECT MAX(id_cotizar) AS id_cotizar FROM tb_cotizar");
    $resultado_ultima_cotizar = $query_ultima_venta->fetch(PDO::FETCH_ASSOC);
    $id_cotizar = $resultado_ultima_cotizar['id_cotizar'];

    session_start();
    $_SESSION['mensaje'] = "Se realizó la cotización correctamente.";
    $_SESSION['icono'] = "success";

    // Redirigir a la página de la factura junto con el ID de la venta y el número de venta
    echo '<script>
        window.location.href = "' . $URL . '/compras/documento_cotizar.php?id_cotizar=' . $id_cotizar . '&nro_cotizacion=' . $nro_cotizacion . '";
    </script>';
exit();
} else {
    $pdo->rollBack();

    session_start();
    $_SESSION['mensaje'] = "Error: no se pudo registrar en la base de datos.";
    $_SESSION['icono'] = "error";
    ?>
    <script>
        location.href = "<?php echo $URL; ?>/compras/cotizar.php";
    </script>
    <?php
}
?>
