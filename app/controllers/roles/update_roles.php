<?php

$id_rol_get = $_GET['id'];
$rol = ''; // Variable para almacenar el nombre del rol

$sql_roles = "SELECT * FROM tb_roles where id_rol = '$id_rol_get' ";
$query_roles = $pdo->prepare($sql_roles);
$query_roles->execute();
$roles_datos = $query_roles->fetchAll(PDO::FETCH_ASSOC);

foreach ($roles_datos as $roles_dato) {
    $rol = $roles_dato['rol'];
}

// Verificar si se envió el formulario para actualizar el rol
if (isset($_POST['submit'])) {
    // Obtener el nombre del rol desde el formulario
    $nuevo_rol = $_POST['nuevo_rol'];

    // Datos a enviar a la API para actualizar el rol
    $data = array(
        'rol' => $nuevo_rol,
        // Otros campos que quieras actualizar...
    );

    // Convertir los datos en formato JSON
    $json_data = json_encode($data);

    // URL de la API de actualización de rol
    $api_url = 'http://localhost:8060/api/rol/editar/' . $id_rol_get;

    // Inicializar el cliente cURL
    $ch = curl_init($api_url);

    // Configurar las opciones del cliente cURL
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT'); // Usar el método HTTP PUT para actualizar
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data); // Datos a enviar en la solicitud
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Content-Length: ' . strlen($json_data)
    ));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Obtener la respuesta en lugar de mostrarla directamente

    // Ejecutar la solicitud cURL
    $response = curl_exec($ch);

    // Obtener el código de respuesta HTTP
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    // Cerrar la conexión cURL
    curl_close($ch);

    // Procesar la respuesta (si la API devuelve alguna)
    if ($httpCode === 200) {
        // Actualización exitosa
        session_start();
        $_SESSION['mensaje'] = "Se actualizó el rol de manera correcta";
        $_SESSION['icono'] = "success";
    } else {
        // Error en la actualización
        session_start();
        $_SESSION['mensaje'] = "Error al actualizar en la base de datos";
        $_SESSION['icono'] = "error";
    }

    // Redireccionar a la página de roles
    header('Location: ' . $URL . '/roles');
    exit;
}

?>
<?php

/*
$id_rol_get = $_GET['id'];

$sql_roles = "SELECT * FROM tb_roles where id_rol = '$id_rol_get' ";
$query_roles = $pdo->prepare($sql_roles);
$query_roles->execute();
$roles_datos = $query_roles->fetchAll(PDO::FETCH_ASSOC);

foreach ($roles_datos as $roles_dato){
    $rol = $roles_dato['rol'];
}*/