<?php

// Verificar si se recibió el ID del producto desde la vista

    $id_producto = $_GET['id_producto'];

    echo "Valor del id_producto: " . $id_producto;

    // Realizar la consulta SQL para obtener los proveedores relacionados con el producto seleccionado
    // Aquí reemplaza el siguiente código con tu consulta SQL para obtener los proveedores relacionados
    // Supongamos que tienes una tabla llamada tb_producto_proveedor que relaciona los productos con los proveedores
    // La consulta puede ser similar a esta:
    $sql_proveedores = "SELECT p.* FROM tb_proveedores p
                        INNER JOIN tb_producto_proveedor pp ON p.id_proveedor = pp.id_proveedor
                        WHERE pp.id_producto = :id_producto";

    // Preparar la consulta
    $query_proveedores = $pdo->prepare($sql_proveedores);

    // Asignar el valor del parámetro :id_producto
    $query_proveedores->bindParam(':id_producto', $id_producto, PDO::PARAM_INT);

    // Ejecutar la consulta
    $query_proveedores->execute();

    // Obtener los datos de los proveedores
    $proveedores_datoss = $query_proveedores->fetchAll(PDO::FETCH_ASSOC);

    // Ahora tenemos los proveedores relacionados con el producto seleccionado en $proveedores_datos
