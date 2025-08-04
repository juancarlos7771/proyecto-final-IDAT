<?php


include ('../../config.php');

$id_producto = $_POST['id_producto'];

// Eliminar las relaciones existentes del producto en la tabla tb_producto_proveedor
$sentencia_eliminar_relaciones = $pdo->prepare("DELETE FROM tb_producto_proveedor WHERE id_producto = :id_producto");
$sentencia_eliminar_relaciones->bindParam(':id_producto', $id_producto);
$sentencia_eliminar_relaciones->execute();

$sentencia = $pdo->prepare("DELETE FROM tb_almacen WHERE id_producto=:id_producto ");
$sentencia->bindParam('id_producto',$id_producto);
if($sentencia->execute()){
    session_start();
    $_SESSION['mensaje'] = "Se elimino el producto de la manera correcta";
    $_SESSION['icono'] = "success";
    header('Location: '.$URL.'/almacen/');
}else{
    session_start();
    $_SESSION['mensaje'] = "Error no se pudo eliminar el registro en la base de datos";
    $_SESSION['icono'] = "error";
    header('Location: '.$URL.'/almacen/delete.php?id='.$id_producto);
}
