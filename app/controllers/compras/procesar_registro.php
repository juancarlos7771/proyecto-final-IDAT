<?php
// Incluir archivo de conexión a la base de datos
include ('../../config.php');

// Obtener los valores del formulario
$num = $_POST['num'];
$fecha = $_POST['fecha'];
$idProveedor = $_POST['id_proveedor'];
$nroFactura = $_POST['nro_factura'];
$fechaIngreso = $_POST['fecha_ingreso'];
$idCompras = $_POST['id_compras']; // Un array con los valores de los productos seleccionados

// Insertar los datos en la tabla tb_registro_compras
$sqlInsertRegistro = "INSERT INTO tb_registro_compras (num, fecha, id_proveedor, nro_factura, fecha_ingreso)
                     VALUES (:num, :fecha, :idProveedor, :nroFactura, :fechaIngreso)";
$stmtInsertRegistro = $pdo->prepare($sqlInsertRegistro);
$stmtInsertRegistro->bindParam(':num', $num);
$stmtInsertRegistro->bindParam(':fecha', $fecha);
$stmtInsertRegistro->bindParam(':idProveedor', $idProveedor);
$stmtInsertRegistro->bindParam(':nroFactura', $nroFactura);
$stmtInsertRegistro->bindParam(':fechaIngreso', $fechaIngreso);
$stmtInsertRegistro->execute();

// Obtener el último ID insertado en tb_registro_compras
$lastInsertId = $pdo->lastInsertId();

// Insertar los datos en la tabla tb_relacion_registro_compra
foreach ($idCompras as $idCompra) {
    $sqlInsertRelacion = "INSERT INTO tb_relacion_registro_compra (id_registro, id_compra)
                          VALUES (:idRegistro, :idCompra)";
    $stmtInsertRelacion = $pdo->prepare($sqlInsertRelacion);
    $stmtInsertRelacion->bindParam(':idRegistro', $lastInsertId);
    $stmtInsertRelacion->bindParam(':idCompra', $idCompra);
    $stmtInsertRelacion->execute();
}
// Mostrar mensaje de éxito
session_start();
$_SESSION['mensaje'] = "Se realizó la compra correctamente.";
$_SESSION['icono'] = "success";

// Redireccionar a donde quieras después de guardar los datos
header('Location: /compras.php');
exit();
?>
