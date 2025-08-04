<?php

include('../../config.php');

$nro_cotizacion = $_GET['nro_cotizacion'];
$id_producto = $_GET['id_producto'];


// Verificar si el producto ya está en el carrito
$verificar_producto = $pdo->prepare("SELECT COUNT(*) FROM tb_carrito_cotizar WHERE nro_cotizacion = :nro_cotizacion AND id_producto = :id_producto");
$verificar_producto->bindParam(':nro_cotizacion', $nro_cotizacion);
$verificar_producto->bindParam(':id_producto', $id_producto);
$verificar_producto->execute();
$producto_existente = $verificar_producto->fetchColumn();

if ($producto_existente) {
    $mensaje2 = "El producto ya fue agregado al carrito.";
    echo '<script>$("#mensaje-error2").text("' . $mensaje2 . '");</script>';
    exit();
}

// Continuar con la inserción en caso de que la cantidad sea válida
$sentencia = $pdo->prepare("INSERT INTO tb_carrito_cotizar (nro_cotizacion, id_producto, fyh_creacion) 
    VALUES (:nro_cotizacion, :id_producto, :fyh_creacion)");

$sentencia->bindParam(':nro_cotizacion', $nro_cotizacion);
$sentencia->bindParam(':id_producto', $id_producto);
$sentencia->bindParam(':fyh_creacion', $fechaHora);

if ($sentencia->execute()) {
    ?>
    <script>
        location.href = "<?php echo $URL; ?>/compras/cotizar.php";
    </script>
    <?php
} else {
    session_start();
    $_SESSION['mensaje'] = "Error: no se pudo registrar en la base de datos";
    $_SESSION['icono'] = "error";
    header('Location: ' . $URL . '/compras/cotizar.php');
    exit();
}
?>

