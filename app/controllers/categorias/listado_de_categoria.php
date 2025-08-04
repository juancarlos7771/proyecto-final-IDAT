<?php


$api_url = 'http://localhost:8060/api/categoria/listar';
$categorias_json = file_get_contents($api_url);
$categorias_datos = json_decode($categorias_json, true);

/*$sql_categorias = "SELECT * FROM tb_categorias ";
$query_categorias = $pdo->prepare($sql_categorias);
$query_categorias->execute();
$categorias_datos = $query_categorias->fetchAll(PDO::FETCH_ASSOC);*/