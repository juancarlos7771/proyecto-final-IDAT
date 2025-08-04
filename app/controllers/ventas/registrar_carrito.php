<?php

include('../../config.php');

$nro_venta = $_GET['nro_venta'];
$id_producto = $_GET['id_producto'];
$cantidad = $_GET['cantidad'];

// Obtener el stock disponible del producto
$stock_disponible = 0;
$obtener_stock = $pdo->prepare("SELECT stock FROM tb_almacen WHERE id_producto = :id_producto");
$obtener_stock->bindParam(':id_producto', $id_producto);
$obtener_stock->execute();
$resultado_stock = $obtener_stock->fetch(PDO::FETCH_ASSOC);

if ($resultado_stock) {
    $stock_disponible = $resultado_stock['stock'];
}

// Verificar si la cantidad ingresada supera el stock disponible
if ($cantidad > $stock_disponible) {
    $mensaje = "No hay suficiente stock disponible. La cantidad ingresada es mayor que el stock disponible.";
    echo '<script>$("#mensaje-error").text("' . $mensaje . '");</script>';
    exit();
}
// Verificar si el producto ya está en el carrito
$verificar_producto = $pdo->prepare("SELECT COUNT(*) FROM tb_carrito WHERE nro_venta = :nro_venta AND id_producto = :id_producto");
$verificar_producto->bindParam(':nro_venta', $nro_venta);
$verificar_producto->bindParam(':id_producto', $id_producto);
$verificar_producto->execute();
$producto_existente = $verificar_producto->fetchColumn();

if ($producto_existente) {
    $mensaje2 = "El producto ya fue agregado al carrito.";
    echo '<script>$("#mensaje-error2").text("' . $mensaje2 . '");</script>';
    exit();
}
// Obtener la cantidad ingresada
$cantidad = $_GET['cantidad'];

// Validar que la cantidad sea un número positivo mayor a 1
if (!is_numeric($cantidad) || $cantidad <= 0) {
    $mensaje3 = "La cantidad debe ser un número positivo mayor a 1.";
    echo '<script>$("#mensaje-error3").text("' . $mensaje3 . '");</script>';
    exit();
}

// Continuar con la inserción en caso de que la cantidad sea válida
$sentencia = $pdo->prepare("INSERT INTO tb_carrito (nro_venta, id_producto, cantidad, fyh_creacion) 
    VALUES (:nro_venta, :id_producto, :cantidad, :fyh_creacion)");

$sentencia->bindParam(':nro_venta', $nro_venta);
$sentencia->bindParam(':id_producto', $id_producto);
$sentencia->bindParam(':cantidad', $cantidad);
$sentencia->bindParam(':fyh_creacion', $fechaHora);

if ($sentencia->execute()) {
    ?>
    <script>
        location.href = "<?php echo $URL; ?>/ventas/create.php";
    </script>
    <?php
} else {
    session_start();
    $_SESSION['mensaje'] = "Error: no se pudo registrar en la base de datos";
    $_SESSION['icono'] = "error";
    header('Location: ' . $URL . '/ventas/create.php');
    exit();
}
?>

