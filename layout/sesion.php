<?php

session_start();
if(isset($_SESSION['session user'])){
// echo "si existe sesion";
$usuario=$_SESSION['session user'];
}else{
    header('Location: '.$URL.'/login');
}
?>