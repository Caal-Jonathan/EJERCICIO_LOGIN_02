<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$db = "login_01";
$port = 3307;

$conn = mysqli_connect($servidor,$usuario,$clave,$db,$port);

if(!$conn){
    die("ERROR DE CONEXION" . mysqli_connect_error());
}


?>