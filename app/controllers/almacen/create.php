<?php



include ('../../config.php');


$codigo = $_POST['codigo'];
$id_categoria = $_POST['id_categoria'];
$nombre = $_POST['nombre'];
$id_usuario = $_POST['id_usuario'];
$descripcion = $_POST['descripcion'];
$stock = $_POST['stock'];
$stock_minimo = $_POST['stock_minimo'];
$stock_maximo = $_POST['stock_maximo'];
$precio_compra = $_POST['precio_compra'];
$precio_venta = $_POST['precio_venta'];
$fecha_ingreso = $_POST['fecha_ingreso'];


$image = $_POST['image'];

$nombreDelArchivo = date("Y-m-d-h-i-s");
$filename = $nombreDelArchivo."__".$_FILES['image']['name'];
$location = "../../../almacen/img_productos/".$filename;

move_uploaded_file($_FILES['image']['tmp_name'],$location);


$sentencia = $pdo->prepare("INSERT INTO tb_almacen
       ( codigo, nombre, descripcion, stock, stock_minimo, stock_maximo, precio_compra, precio_venta, fecha_ingreso, imagen, id_usuario, id_categoria, fyh_creacion) 
VALUES (:codigo,:nombre,:descripcion,:stock,:stock_minimo,:stock_maximo,:precio_compra,:precio_venta,:fecha_ingreso,:imagen,:id_usuario,:id_categoria,:fyh_creacion)");

$sentencia->bindParam('codigo',$codigo);
$sentencia->bindParam('nombre',$nombre);
$sentencia->bindParam('descripcion',$descripcion);
$sentencia->bindParam('stock',$stock);
$sentencia->bindParam('stock_minimo',$stock_minimo);
$sentencia->bindParam('stock_maximo',$stock_maximo);
$sentencia->bindParam('precio_compra',$precio_compra);
$sentencia->bindParam('precio_venta',$precio_venta);
$sentencia->bindParam('fecha_ingreso',$fecha_ingreso);
$sentencia->bindParam('imagen',$filename);
$sentencia->bindParam('id_usuario',$id_usuario);
$sentencia->bindParam('id_categoria',$id_categoria);
$sentencia->bindParam('fyh_creacion',$fechaHora);

if($sentencia->execute()){

    $stmt = $pdo->query("SELECT MAX(id_producto) AS max_id FROM tb_almacen");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $id_producto = $row['max_id'];

    // Obtener los proveedores seleccionados del formulario
    if (isset($_POST['proveedores']) && is_array($_POST['proveedores'])) {
        $proveedores_seleccionados = $_POST['proveedores'];
    } else {
        $proveedores_seleccionados = array();
    }

    // Guardar la relación entre el producto y los proveedores seleccionados
    foreach ($proveedores_seleccionados as $id_proveedor) {
        $sentencia_relacion = $pdo->prepare("INSERT INTO tb_producto_proveedor (id_producto, id_proveedor) VALUES (:id_producto, :id_proveedor)");
        $sentencia_relacion->bindParam(':id_producto', $id_producto);
        $sentencia_relacion->bindParam(':id_proveedor', $id_proveedor);
        $sentencia_relacion->execute();
    }


    session_start();
    $_SESSION['mensaje'] = "Se registro el producto de la manera correcta";
    $_SESSION['icono'] = "success";
    header('Location: '.$URL.'/almacen/');
}else{
    session_start();
    $_SESSION['mensaje'] = "Error no se pudo registrar en la base de datos";
    $_SESSION['icono'] = "error";
    header('Location: '.$URL.'/almacen/create.php');
}




