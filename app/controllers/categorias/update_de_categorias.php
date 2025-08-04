<?php
include('../../config.php');

$nombre_categoria = $_GET['nombre_categoria'];
$id_categoria = $_GET['id_categoria'];

// Datos a enviar a la API para actualizar la categoría
$data = array(
    'nombre_categoria' => $nombre_categoria,
    // Otros campos que quieras actualizar...
);

// Convertir los datos en formato JSON
$json_data = json_encode($data);

// URL de la API de edición de categoría
$api_url = 'http://localhost:8060/api/categoria/editar/' . $id_categoria;

// Inicializar el cliente cURL
$ch = curl_init($api_url);

// Configurar las opciones del cliente cURL
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT'); // Usar el método HTTP PUT para actualizar
curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data); // Datos a enviar en la solicitud
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Obtener la respuesta en lugar de mostrarla directamente

// Configurar las cabeceras para indicar que se envía JSON
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json',
    'Content-Length: ' . strlen($json_data)
));

// Ejecutar la solicitud cURL
$response = curl_exec($ch);

// Obtener el código de respuesta HTTP
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// Cerrar la conexión cURL
curl_close($ch);

// Procesar la respuesta (si la API devuelve alguna)
if ($httpCode === 200) {
    // Edición exitosa
    session_start();
    $_SESSION['mensaje'] = "Se actualizó la categoría de manera correcta";
    $_SESSION['icono'] = "success";
    echo '<script>
        // Cierra el modal
        $("#modal-update' . $id_categoria . '").modal("hide");
        
        // Recarga la página de categorías
        window.location.href = "' . $URL . '/categorias";
    </script>';
    exit;
} else {
    // Error en la edición
    session_start();
    $_SESSION['mensaje'] = "Error al actualizar en la base de datos";
    $_SESSION['icono'] = "error";
    echo '<script>
        // Cierra el modal
        $("#modal-update' . $id_categoria . '").modal("hide");
        
        // Recarga la página de categorías
        window.location.href = "' . $URL . '/categorias";
    </script>';
    exit;
}


/*
include ('../../config.php');

$nombre_categoria = $_GET['nombre_categoria'];
$id_categoria = $_GET['id_categoria'];

$sentencia = $pdo->prepare("UPDATE tb_categorias
    SET nombre_categoria=:nombre_categoria,
        fyh_actualizacion=:fyh_actualizacion 
    WHERE id_categoria = :id_categoria ");

$sentencia->bindParam('nombre_categoria',$nombre_categoria);
$sentencia->bindParam('fyh_actualizacion',$fechaHora);
$sentencia->bindParam('id_categoria',$id_categoria);
if($sentencia->execute()){
    session_start();
    $_SESSION['mensaje'] = "Se actualizo la categoria de la manera correcta";
    $_SESSION['icono'] = "success";
    //header('Location: '.$URL.'/roles/');
    ?>
    <script>
        location.href = "<?php echo $URL;?>/categorias";
    </script>
    <?php
}else{
    session_start();
    $_SESSION['mensaje'] = "Error no se pudo actualizar en la base de datos";
    $_SESSION['icono'] = "error";
    // header('Location: '.$URL.'/roles/update.php?id='.$id_rol);
    ?>
    <script>
        location.href = "<?php echo $URL;?>/categorias";
    </script>
    <?php
}*/



