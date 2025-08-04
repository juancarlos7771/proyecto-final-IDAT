<?php
include ('../../config.php');

$id_compra = $_POST['id_compra'];

// Obtener los productos y cantidades de la tabla tb_compra
$sql = "SELECT id_producto, cantidad FROM tb_compras WHERE id_compra = :id_compra";
$query = $pdo->prepare($sql);
$query->bindParam(':id_compra', $id_compra, PDO::PARAM_INT);
$query->execute();
$productos = $query->fetchAll(PDO::FETCH_ASSOC);

foreach ($productos as $producto) {
    $idProducto = $producto['id_producto'];
    $cantidad = $producto['cantidad'];

    // Actualizar el stock en la tabla tb_almacen
    $sqlUpdate = "UPDATE tb_almacen SET stock = stock + :cantidad WHERE id_producto = :idProducto";
    $queryUpdate = $pdo->prepare($sqlUpdate);
    $queryUpdate->bindParam(':cantidad', $cantidad, PDO::PARAM_INT);
    $queryUpdate->bindParam(':idProducto', $idProducto, PDO::PARAM_INT);
    $queryUpdate->execute();
}

echo json_encode(['message' => 'Stock actualizado correctamente']);
?>


