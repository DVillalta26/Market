<?php
include ('../../config.php');

$nombre = $_POST['usuario_nombres'];
$usuario = $_POST['usuario_nombre'];
$contrasena = $_POST['usuario_contrasena'];

$sentencia = $pdo->prepare(
    "INSERT INTO usuario (usuario_nombres, usuario_nombre, usuario_contrasena,usuario_creacion)
     VALUES (:nombres, :usuario, :contrasena, :creacion)");

$sentencia->bindParam(':nombres', $nombre);
$sentencia->bindParam(':usuario', $usuario);
$sentencia->bindParam(':contrasena', $contrasena);
$sentencia->bindParam(':creacion', $fechaHora);
$sentencia->execute();