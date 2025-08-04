<?php
include ('../../config.php');
$idCompra = $_GET['idCompra'];

// Realizar la consulta SQL para obtener el nombre, precio_compra y cantidad del producto
$sql = "SELECT a.nombre, a.precio_compra, c.cantidad, c.id_compra
        FROM tb_almacen a
        JOIN tb_compras c ON a.id_producto = c.id_producto
        WHERE c.id_compra = :idCompra";

$query = $pdo->prepare($sql);
$query->bindParam(':idCompra', $idCompra, PDO::PARAM_INT);
$query->execute();

$productos = $query->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($productos);
?>


