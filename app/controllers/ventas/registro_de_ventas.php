<?php
include ('../../config.php');

$nro_venta = $_POST['nro_venta'];
$id_cliente = $_POST['id_cliente'];
$total_a_cancelar = $_POST['total_a_cancelar'];
$total_pagado = $_POST['total_pagado'];
$tipo_pago = $_POST['tipo_pago']; // Obtener el valor del select

// Validar que el total a cancelar sea un número válido y mayor a cero
if (empty($total_pagado) || !is_numeric($total_pagado) || $total_pagado <= 0) {
    $mensaje5 = "El total pagado debe ser un número entero mayor a 0.";
    echo '<script>$("#mensaje-error5").text("' . $mensaje5 . '");</script>';
    exit();
}

// Validar que el total pagado sea mayor o igual al monto a cancelar
if ($total_pagado < $total_a_cancelar) {
    $mensaje6 = "El total pagado debe ser mayor o igual al monto a cancelar.";
    echo '<script>$("#mensaje-error5").text("' . $mensaje6 . '");</script>';
    exit();
}
$tipo_pago_texto = '';
switch ($tipo_pago) {
    case '1':
        $tipo_pago_texto = 'Efectivo';
        break;
    case '2':
        $tipo_pago_texto = 'Yape';
        break;
    case '3':
        $tipo_pago_texto = 'Plin';
        break;
    default:
        $tipo_pago_texto = '';
        break;
}


$pdo->beginTransaction();
$sentencia = $pdo->prepare("INSERT INTO tb_ventas (nro_venta, id_cliente, total_pagado, fyh_creacion,  tipo_pago_texto) 
VALUES (:nro_venta, :id_cliente, :total_pagado, :fyh_creacion, :tipo_pago_texto)");

$sentencia->bindParam(':nro_venta', $nro_venta);
$sentencia->bindParam(':id_cliente', $id_cliente);
$sentencia->bindParam(':total_pagado', $total_a_cancelar);
$sentencia->bindParam(':fyh_creacion', $fechaHora);
$sentencia->bindParam(':tipo_pago_texto', $tipo_pago_texto); // Agregar el texto correspondiente al tipo de pago


if ($sentencia->execute()) {
    $pdo->commit();
    
    // Obtener el ID de la última venta registrada
    $query_ultima_venta = $pdo->query("SELECT MAX(id_venta) AS id_venta FROM tb_ventas");
    $resultado_ultima_venta = $query_ultima_venta->fetch(PDO::FETCH_ASSOC);
    $id_venta = $resultado_ultima_venta['id_venta'];

    session_start();
    $_SESSION['mensaje'] = "Se realizó la venta correctamente.";
    $_SESSION['icono'] = "success";

    // Redirigir a la página de la factura junto con el ID de la venta y el número de venta
    echo '<script>
        window.location.href = "' . $URL . '/ventas/factura.php?id_venta=' . $id_venta . '&nro_venta=' . $nro_venta . '";
    </script>';
exit();
} else {
    $pdo->rollBack();

    session_start();
    $_SESSION['mensaje'] = "Error: no se pudo registrar en la base de datos.";
    $_SESSION['icono'] = "error";
    ?>
    <script>
        location.href = "<?php echo $URL; ?>/ventas/create.php";
    </script>
    <?php
}
?>
