<?php


include ('../../config.php');

$id_carrito_cotizar = $_POST['id_carrito_cotizar'];

$sentencia = $pdo->prepare("DELETE FROM tb_carrito_cotizar WHERE id_carrito_cotizar=:id_carrito_cotizar");

$sentencia->bindParam('id_carrito_cotizar',$id_carrito_cotizar);

if($sentencia->execute()){
    ?>
    <script>
        location.href = "<?php echo $URL;?>/compras/cotizar.php";
    </script>
    <?php
}else{
    ?>

    <?php
}