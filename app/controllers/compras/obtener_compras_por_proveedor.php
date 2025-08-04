<?php
include ('../../config.php');
$idProveedor = $_GET['idProveedor'];

// Realizar la consulta SQL para obtener las compras del proveedor que no están registradas
$sql = "SELECT c.id_compra FROM tb_compras c
        LEFT JOIN tb_relacion_registro_compra r ON c.id_compra = r.id_compra
        WHERE c.id_proveedor = :idProveedor AND r.id_compra IS NULL";
$query = $pdo->prepare($sql);
$query->bindParam(':idProveedor', $idProveedor, PDO::PARAM_INT);
$query->execute();

$compras = $query->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($compras);

?>
