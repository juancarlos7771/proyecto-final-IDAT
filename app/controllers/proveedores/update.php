<?php
include('../../config.php');

$id_proveedor = $_GET['id_proveedor'];
$nombre_proveedor = $_GET['nombre_proveedor'];
$celular = $_GET['celular'];
$telefono = $_GET['telefono'];
$empresa = $_GET['empresa'];
$email = $_GET['email'];
$direccion = $_GET['direccion'];

// Datos a enviar a la API para actualizar el proveedor
$data = array(
    'nombre_proveedor' => $nombre_proveedor,
    'celular' => $celular,
    'telefono' => $telefono,
    'empresa' => $empresa,
    'email' => $email,
    'direccion' => $direccion
);

// ... Código anterior para obtener los datos a enviar a la API ...

// Convertir los datos en formato JSON
$json_data = json_encode($data);

// URL de la API de edición de proveedores
$api_url = 'http://localhost:8060/api/proveedor/editar/' . $id_proveedor;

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
    // Edición exitosa
    session_start();
    $_SESSION['mensaje'] = "Se actualizó al proveedor de manera correcta";
    $_SESSION['icono'] = "success";
    echo '<script>
        // Cierra el modal
        $("#modal-update' . $id_proveedor . '").modal("hide");
        
        // Recarga la página de proveedores
        window.location.href = "' . $URL . '/proveedores";
    </script>';
    exit;
} else {
    // Error en la edición
    session_start();
    $_SESSION['mensaje'] = "Error al actualizar en la base de datos";
    $_SESSION['icono'] = "error";
}

// Redireccionar a la página de proveedores
header('Location: '.$URL.'/proveedores');
exit;

?>

<?php

/*
include ('../../config.php');

$id_proveedor = $_GET['id_proveedor'];
$nombre_proveedor = $_GET['nombre_proveedor'];
$celular = $_GET['celular'];
$telefono = $_GET['telefono'];
$empresa = $_GET['empresa'];
$email = $_GET['email'];
$direccion = $_GET['direccion'];

$sentencia = $pdo->prepare("UPDATE tb_proveedores
    SET nombre_proveedor=:nombre_proveedor,
        celular=:celular,
        telefono=:telefono,
        empresa=:empresa,
        email=:email,
        direccion=:direccion,
        fyh_actualizacion=:fyh_actualizacion 
    WHERE id_proveedor = :id_proveedor ");

$sentencia->bindParam('nombre_proveedor',$nombre_proveedor);
$sentencia->bindParam('celular',$celular);
$sentencia->bindParam('telefono',$telefono);
$sentencia->bindParam('empresa',$empresa);
$sentencia->bindParam('email',$email);
$sentencia->bindParam('direccion',$direccion);
$sentencia->bindParam('fyh_actualizacion',$fechaHora);
$sentencia->bindParam('id_proveedor',$id_proveedor);


if($sentencia->execute()){
    session_start();
    // echo "se registro correctamente";
    $_SESSION['mensaje'] = "Se alctualizo al proveedor de la manera correcta";
    $_SESSION['icono'] = "success";
    // header('Location: '.$URL.'/categorias/');
    ?>
    <script>
        location.href = "<?php echo $URL;?>/proveedores";
    </script>
    <?php
}else{
    session_start();
    $_SESSION['mensaje'] = "Error no se pudo registrar en la base de datos";
    $_SESSION['icono'] = "error";
    //  header('Location: '.$URL.'/categorias');
    ?>
    <script>
        location.href = "<?php echo $URL;?>/proveedores";
    </script>
    <?php
}*/
