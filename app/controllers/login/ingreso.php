<?php

include('../../config.php');

session_start();

$email = $_POST['email'];
$password_user = $_POST['password_user'];

$intentos_permitidos = 3; // Número máximo de intentos permitidos
$tiempo_bloqueo_minutos = 1; // Duración del bloqueo en minutos
$tiempo_reintentar_minutos = 30; // Tiempo para permitir nuevos intentos después de exceder el límite

if (isset($_SESSION['intentos'])) {
    $_SESSION['intentos']++;
} else {
    $_SESSION['intentos'] = 1;
}

if (isset($_SESSION['ultimo_intento_fallido']) && time() - $_SESSION['ultimo_intento_fallido'] > $tiempo_reintentar_minutos * 60) {
    // Ha pasado el tiempo necesario para permitir nuevos intentos, restablecer el contador y el bloqueo
    unset($_SESSION['intentos']);
    unset($_SESSION['bloqueo']);
}

if ($_SESSION['intentos'] > $intentos_permitidos) {
    if (!isset($_SESSION['bloqueo'])) {
        $_SESSION['bloqueo'] = time() + ($tiempo_bloqueo_minutos * 60); // Calcula el tiempo de desbloqueo
    }

    if (time() < $_SESSION['bloqueo']) {
        $tiempo_restante = ceil(($_SESSION['bloqueo'] - time()) / 60);
        echo "Se ha excedido el número máximo de intentos. Por favor, espere $tiempo_restante minutos antes de intentarlo de nuevo.";
        exit;
    } else {
        unset($_SESSION['intentos']); // Reinicia el contador de intentos
        unset($_SESSION['bloqueo']); // Elimina el tiempo de bloqueo
    }
}

$contador = 0;
$sql = "SELECT * FROM tb_usuarios WHERE email = :email";
$query = $pdo->prepare($sql);
$query->bindParam(':email', $email);
$query->execute();
$usuarios = $query->fetchAll(PDO::FETCH_ASSOC);

foreach ($usuarios as $usuario) {
    $contador = $contador + 1;
    $email_tabla = $usuario['email'];
    $nombres = $usuario['nombres'];
    $password_user_tabla = $usuario['password_user'];

    // Validar la contraseña proporcionada por el usuario con la contraseña almacenada en la base de datos
    if ($contador > 0 && password_verify($password_user, $password_user_tabla)) {
        // El usuario se ha autenticado correctamente
        // Realizar las acciones necesarias después de un inicio de sesión exitoso

        $_SESSION['sesion_email'] = $email;

        // Obtener el id del rol del usuario desde la base de datos
        $id_rol = $usuario['id_rol'];

        // Realizar una consulta para obtener el nombre del rol del usuario
        $sql_rol = "SELECT rol FROM tb_roles WHERE id_rol = :id_rol";
        $query_rol = $pdo->prepare($sql_rol);
        $query_rol->bindParam(':id_rol', $id_rol);
        $query_rol->execute();
        $rol_result = $query_rol->fetch(PDO::FETCH_ASSOC);

        // Verificar si se obtuvo el nombre del rol
        if ($rol_result) {
            $nombre_rol = $rol_result['rol'];

            // Redirigir según el nombre del rol del usuario
            if ($nombre_rol === 'VENDEDOR') {
                header('Location: '.$URL.'/ventas/create.php');
                exit;
            } elseif ($nombre_rol === 'ALMACEN') {
                header('Location: '.$URL.'/almacen/create.php');
                exit;
            } else {
                // Redirigir al contenido del administrador
                header('Location: '.$URL.'/');
                exit;
            } 
        }
    } else {
        // El usuario no se ha autenticado correctamente, aumentar el contador de intentos
        $_SESSION['intentos']++;

        // Almacenar la fecha y hora del intento fallido en la variable de sesión
        $_SESSION['ultimo_intento_fallido'] = time();

        if ($_SESSION['intentos'] > $intentos_permitidos) {
            // Si se han excedido los intentos permitidos, establecer el tiempo de bloqueo
            $_SESSION['bloqueo'] = time() + ($tiempo_bloqueo_minutos * 60);
        } else {
            // El usuario se equivocó en el inicio de sesión, mostrar mensaje de error
            $_SESSION['mensaje'] = 'Error: Usuario o contraseña incorrectos.';
        }
    }
}

// Redirigir a la vista de login
header('Location: '.$URL.'/login'); // Reemplaza "ruta-de-tu-vista" con la URL de la vista de login
exit;

// ...
