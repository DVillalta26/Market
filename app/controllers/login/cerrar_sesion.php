<?php
include ('../../config.php');

session_start();

if(isset($_SESSION['session user'])){
session_destroy();
header('Location: '.$URL.'/login');
}
