<?php


include ('../../config.php');

$rol = $_POST['rol'];
$permisos = isset($_POST['permisos']) ? $_POST['permisos'] : [];

$sentencia = $pdo->prepare("INSERT INTO tb_roles (rol, fyh_creacion) VALUES (:rol, :fyh_creacion)");
$sentencia->bindParam(':rol', $rol);
$sentencia->bindParam(':fyh_creacion', $fechaHora);

if ($sentencia->execute()) {
    $rol_id = $pdo->lastInsertId(); // Obtener el ID del rol insertado

    // Insertar los permisos en la tabla roles_opciones
    foreach ($permisos as $opcion_id) {
        $sentencia_permiso = $pdo->prepare("INSERT INTO roles_opciones (id_rol, id_opcion) VALUES (:id_rol, :id_opcion)");
        $sentencia_permiso->bindParam(':id_rol', $rol_id);
        $sentencia_permiso->bindParam(':id_opcion', $opcion_id);
        $sentencia_permiso->execute();
    }

    session_start();
    $_SESSION['mensaje'] = "Se registró el rol correctamente";
    $_SESSION['icono'] = "success";
    header('Location: '.$URL.'/roles/');
} else {
    session_start();
    $_SESSION['mensaje'] = "Error: no se pudo registrar en la base de datos";
    $_SESSION['icono'] = "error";
    header('Location: '.$URL.'/roles/create.php');
}






