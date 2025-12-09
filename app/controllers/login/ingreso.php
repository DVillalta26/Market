<?php
include ('../../config.php');
$user = $_POST['user'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuario WHERE usuario_nombre='$user' AND usuario_contrasena='$password'";
$query = $pdo->prepare($sql);
$query->execute();
$usuarios = $query->fetchAll(PDO::FETCH_ASSOC);

foreach ($usuarios as $usuario){

    $contador = $contador +1;
    $usuario_tabla = $usuario['usuario_nombre'];
}

if($contador==0){

    echo "Datos incorrectos, vuelva a intentarlo";
    session_start();
    $_SESSION['mensaje'] = "Error";
    header('Location:'.$URL.'/login');

}else{
    echo "Datos correctos";
    session_start();
    $_SESSION['session user'] = $user;
    header('Location:'.$URL.'/index.php');
}