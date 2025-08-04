<?php
include ('../../config.php');
session_start();

if (isset($_SESSION['sesion_email'])) {
    // Obtener todos los números de venta presentes en la tabla tb_ventas
    $sqlNumerosVenta = "SELECT nro_venta FROM tb_ventas";
    $stmtNumerosVenta = $pdo->prepare($sqlNumerosVenta);
    $stmtNumerosVenta->execute();
    $numerosVenta = $stmtNumerosVenta->fetchAll(PDO::FETCH_COLUMN);

    // Obtener todos los carritos
    $sqlObtenerCarritos = "SELECT nro_venta FROM tb_carrito";
    $stmtObtenerCarritos = $pdo->prepare($sqlObtenerCarritos);
    $stmtObtenerCarritos->execute();
    $carritos = $stmtObtenerCarritos->fetchAll(PDO::FETCH_COLUMN);

    // Verificar si el número de venta de cada carrito no está presente en tb_ventas, y en ese caso, eliminar el carrito
    foreach ($carritos as $nro_carrito) {
        if (!in_array($nro_carrito, $numerosVenta)) {
            // Si el número de venta no está registrado en tb_ventas, entonces limpiar el carrito
            $sqlLimpiarCarrito = "DELETE FROM tb_carrito WHERE nro_venta = :nro_venta";
            $stmtLimpiarCarrito = $pdo->prepare($sqlLimpiarCarrito);
            $stmtLimpiarCarrito->bindParam(':nro_venta', $nro_carrito, PDO::PARAM_INT);
            $stmtLimpiarCarrito->execute();
        }
    }
}

// Destruir la sesión
session_destroy();

header('Location: '.$URL.'/');
?>
