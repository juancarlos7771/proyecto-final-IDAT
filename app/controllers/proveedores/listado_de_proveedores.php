<?php

$api_url = 'http://localhost:8060/api/proveedor/listar';
$proveedores_json = file_get_contents($api_url);
$proveedores_datos = json_decode($proveedores_json, true);




/*
$sql_proveedores = "SELECT * FROM tb_proveedores ";
$query_proveedores = $pdo->prepare($sql_proveedores);
$query_proveedores->execute();
$proveedores_datos = $query_proveedores->fetchAll(PDO::FETCH_ASSOC);*/