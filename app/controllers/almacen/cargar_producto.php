<?php
// URL del API
$api_url = 'http://localhost:8060/api/api/productos/';

// Obtener el ID del producto desde la URL
$id_producto_get = $_GET['id'];

// Completar la URL del API con el ID del producto
$api_url .= $id_producto_get;

// Realizar la solicitud HTTP GET al API y obtener los datos en formato JSON
$json_data = file_get_contents($api_url);

// Decodificar los datos JSON en un array asociativo
$productos_datos = json_decode($json_data, true);

// Verificar si la solicitud fue exitosa y procesar los datos
if ($productos_datos !== null) {
    // Obtener los datos del producto desde el array asociativo
    $codigo = $productos_datos['codigo'];
    $nombre = $productos_datos['nombre'];
    $descripcion = $productos_datos['descripcion'];
    $stock = $productos_datos['stock'];
    $stock_minimo = $productos_datos['stock_minimo'];
    $stock_maximo = $productos_datos['stock_maximo'];
    $precio_compra = $productos_datos['precio_compra'];
    $precio_venta = $productos_datos['precio_venta'];
    $fecha_ingreso = $productos_datos['fecha_ingreso'];
    $imagen = $productos_datos['imagen'];

    // Obtener el ID de la categoría y del usuario relacionados con el producto
    $id_categoria = $productos_datos['id_categoria'];
    $id_usuario = $productos_datos['id_usuario'];

    // Realizar la consulta SQL para obtener los datos de la categoría
    // y el usuario relacionados con el producto
    // Aquí debes adaptar la consulta SQL según la estructura de tu base de datos
    // y la relación entre las tablas tb_categorias y tb_usuarios con tb_almacen.
    // Por ejemplo:
    $sql_categoria = "SELECT nombre_categoria FROM tb_categorias WHERE id_categoria = $id_categoria";
    $query_categoria = $pdo->prepare($sql_categoria);
    $query_categoria->execute();
    $categoria_datos = $query_categoria->fetch(PDO::FETCH_ASSOC);
    $nombre_categoria = $categoria_datos['nombre_categoria'];

    $sql_usuario = "SELECT email FROM tb_usuarios WHERE id_usuario = $id_usuario";
    $query_usuario = $pdo->prepare($sql_usuario);
    $query_usuario->execute();
    $usuario_datos = $query_usuario->fetch(PDO::FETCH_ASSOC);
    $email = $usuario_datos['email'];

    // Ahora tienes los datos del producto, la categoría y el usuario
    // que puedes utilizar en tu proyecto PHP como lo necesites.
    // Por ejemplo, podrías mostrarlos en una página HTML, guardarlos en variables, etc.
} else {
    // Manejar el caso de que la solicitud falle o el producto no exista
    // Puedes mostrar un mensaje de error o redirigir a una página de error, por ejemplo.
    echo "Error al obtener los datos del producto.";
}
?>

<?php


/*
$id_producto_get = $_GET['id'];

$sql_productos = "SELECT *, cat.nombre_categoria as categoria, u.email as email, u.id_usuario as id_usuario
                  FROM tb_almacen as a INNER JOIN tb_categorias as cat ON a.id_categoria = cat.id_categoria 
                  INNER JOIN tb_usuarios as u ON u.id_usuario = a.id_usuario WHERE id_producto = '$id_producto_get'";
$query_productos = $pdo->prepare($sql_productos);
$query_productos->execute();
$productos_datos = $query_productos->fetchAll(PDO::FETCH_ASSOC);

foreach ($productos_datos as $productos_dato){
    $codigo = $productos_dato['codigo'];
    $nombre_categoria = $productos_dato['nombre_categoria'];
    $nombre = $productos_dato['nombre'];
    $email = $productos_dato['email'];
    $id_usuario = $productos_dato['id_usuario'];
    $descripcion = $productos_dato['descripcion'];
    $stock = $productos_dato['stock'];
    $stock_minimo = $productos_dato['stock_minimo'];
    $stock_maximo = $productos_dato['stock_maximo'];
    $precio_compra = $productos_dato['precio_compra'];
    $precio_venta = $productos_dato['precio_venta'];
    $fecha_ingreso = $productos_dato['fecha_ingreso'];
    $imagen = $productos_dato['imagen'];
}*/