<?php

include('../../config.php');

$nombre_categoria = $_GET['nombre_categoria'];

// Crear un array con los datos de la categoría a registrar
$categoriaData = array(
    'nombre_categoria' => $nombre_categoria,
);

// Convertir el array a formato JSON
$categoriaDataJSON = json_encode($categoriaData);

// URL de tu API para registrar la categoría
$apiUrl = 'http://localhost:8060/api/categoria/registrar';

// Inicializar la sesión cURL
$ch = curl_init();

// Configurar las opciones de la solicitud cURL para una petición POST
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $categoriaDataJSON);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Ejecutar la solicitud cURL y obtener la respuesta
$response = curl_exec($ch);

// Obtener el código de respuesta HTTP
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// Cerrar la sesión cURL
curl_close($ch);

// Verificar el código de respuesta HTTP para determinar si el registro fue exitoso
if ($httpCode === 201) {
    session_start();
    $_SESSION['mensaje'] = "Se registró la categoría de manera correcta";
    $_SESSION['icono'] = "success";
    ?>
    <script>
        location.href = "<?php echo $URL; ?>/categorias";
    </script>
    <?php
} else {
    session_start();
    $_SESSION['mensaje'] = "Error al registrar en la base de datos";
    $_SESSION['icono'] = "error";
    ?>
    <script>
        location.href = "<?php echo $URL; ?>/categorias";
    </script>
    <?php
}
?>
<?php
/*include ('../../config.php');

$nombre_categoria = $_GET['nombre_categoria'];

$sentencia = $pdo->prepare("INSERT INTO tb_categorias
       ( nombre_categoria, fyh_creacion) 
VALUES (:nombre_categoria,:fyh_creacion)");

$sentencia->bindParam('nombre_categoria',$nombre_categoria);
$sentencia->bindParam('fyh_creacion',$fechaHora);
if($sentencia->execute()){
    session_start();
   // echo "se registro correctamente";
    $_SESSION['mensaje'] = "Se registro la categoría de la manera correcta";
    $_SESSION['icono'] = "success";
   // header('Location: '.$URL.'/categorias/');
    ?>
    <script>
        location.href = "<?php echo $URL;?>/categorias";
    </script>
    <?php
}else{
    session_start();
    $_SESSION['mensaje'] = "Error no se pudo registrar en la base de datos";
    $_SESSION['icono'] = "error";
  //  header('Location: '.$URL.'/categorias');
    ?>
    <script>
        location.href = "<?php echo $URL;?>/categorias";
    </script>
    <?php
}*/
