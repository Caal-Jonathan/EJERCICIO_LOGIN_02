<?php

include("conexion.php");

$usuario = $_POST["usuario"];
$clave = $_POST["clave"];

$sql = "SELECT * FROM usuarios WHERE usuario ='$usuario' AND clave = '$clave'";

$query = mysqli_query($conn, $sql);

if(mysqli_num_rows($query) > 0){

header("location: bienvenido.php");
exit();
}else{
  echo '
<div style="
    max-width: 400px;
    margin: 50px auto;
    background: white;
    border-radius: 1rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    padding: 20px;
    text-align: center;
">
    <p style="
        color: #d6336c; /* rojo vino para error */
        font-weight: 700;
        font-size: 1.2rem;
        margin: 0;
    ">
        USUARIO O CONTRASEÑA INCORRECTA
    </p>
</div>';
}


?>