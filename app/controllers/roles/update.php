<?php

include ('../../config.php');

$id_rol = $_POST['id_rol'];
$rol = $_POST['rol'];
$permisos = isset($_POST['permisos']) ? $_POST['permisos'] : [];

try {
    $pdo->beginTransaction();

    // Actualizar el nombre del rol en la tabla tb_roles
    $sentencia = $pdo->prepare("UPDATE tb_roles
        SET rol = :rol,
            fyh_actualizacion = :fyh_actualizacion 
        WHERE id_rol = :id_rol");

    $sentencia->bindParam(':rol', $rol);
    $sentencia->bindParam(':fyh_actualizacion', $fechaHora);
    $sentencia->bindParam(':id_rol', $id_rol);
    $sentencia->execute();

    // Eliminar los permisos existentes del rol en la tabla roles_opciones
    $sentencia_eliminar = $pdo->prepare("DELETE FROM roles_opciones WHERE id_rol = :id_rol");
    $sentencia_eliminar->bindParam(':id_rol', $id_rol);
    $sentencia_eliminar->execute();

    // Insertar los nuevos permisos seleccionados en la tabla roles_opciones
    foreach ($permisos as $opcion_id) {
        $sentencia_permiso = $pdo->prepare("INSERT INTO roles_opciones (id_rol, id_opcion) VALUES (:id_rol, :id_opcion)");
        $sentencia_permiso->bindParam(':id_rol', $id_rol);
        $sentencia_permiso->bindParam(':id_opcion', $opcion_id);
        $sentencia_permiso->execute();
    }

    $pdo->commit();

    session_start();
    $_SESSION['mensaje'] = "Se actualizó el rol de manera correcta";
    $_SESSION['icono'] = "success";
    header('Location: '.$URL.'/roles/');
} catch (Exception $e) {
    $pdo->rollback();

    session_start();
    $_SESSION['mensaje'] = "Error al actualizar el rol en la base de datos";
    $_SESSION['icono'] = "error";
    header('Location: '.$URL.'/roles/update.php?id='.$id_rol);
}
?>
