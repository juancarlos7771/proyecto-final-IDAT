<?php
include('../../config.php');

$idCarrito = $_POST['id_carrito'];
$nuevaCantidad = $_POST['nueva_cantidad'];
//echo "Nueva cantidad: " . $nuevaCantidad;
//echo "Nueva carrito: " . $idCarrito;
// Obtener el stock disponible del producto
$stockDisponible = 0;
$obtenerStock = $pdo->prepare("SELECT stock FROM tb_almacen WHERE id_producto IN (SELECT id_producto FROM tb_carrito WHERE id_carrito = :id_carrito)");
$obtenerStock->bindParam(':id_carrito', $idCarrito);
$obtenerStock->execute();
$resultadoStock = $obtenerStock->fetch(PDO::FETCH_ASSOC);

if ($resultadoStock) {
  $stockDisponible = $resultadoStock['stock'];
}
// Validar que la nueva cantidad sea un número entero positivo mayor a 0
if (!ctype_digit($nuevaCantidad) || $nuevaCantidad <= 0) {
  echo "La nueva cantidad debe ser un número entero positivo mayor a 0.";
  exit();
}
// Verificar si la cantidad ingresada supera el stock disponible
if ($nuevaCantidad > $stockDisponible) {
  echo "No hay suficiente stock disponible. La cantidad ingresada es mayor que el stock disponible.";
  exit();
}



// Actualizar la cantidad en la base de datos
$sentencia = $pdo->prepare("UPDATE tb_carrito SET cantidad = :nueva_cantidad WHERE id_carrito = :id_carrito");
$sentencia->bindParam(':nueva_cantidad', $nuevaCantidad);
$sentencia->bindParam(':id_carrito', $idCarrito);

if ($sentencia->execute()) {
  echo "Cantidad actualizada correctamente.";
} else {
  echo "Error al actualizar la cantidad en la base de datos.";
}
?>
