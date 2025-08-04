
<?php
$api_url = 'http://localhost:8060/api/rol/listar';
$roles_json = file_get_contents($api_url);
$roles_datos = json_decode($roles_json, true);
/*

$sql_roles = "SELECT * FROM tb_roles ";
$query_roles = $pdo->prepare($sql_roles);
$query_roles->execute();
$roles_datos = $query_roles->fetchAll(PDO::FETCH_ASSOC);*/