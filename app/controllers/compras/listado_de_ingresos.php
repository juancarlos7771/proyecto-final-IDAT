<?php

$sql_ventas = "SELECT *, cli.nombre_proveedor as nombre_proveedor 
               FROM tb_cotizar as ve INNER JOIN tb_proveedores as cli ON cli.id_proveedor = ve.id_proveedor";
$query_ventas = $pdo->prepare($sql_ventas);
$query_ventas->execute();
$cotizar_compra = $query_ventas->fetchAll(PDO::FETCH_ASSOC);