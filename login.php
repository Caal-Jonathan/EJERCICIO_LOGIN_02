<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
</head>
<body>
    <h2>INICIAR SESIÓN</h2>

    <form action="validar.php" method="POST">
<label>USUARIO: </label>
<input type="text" name="usuario" placeholder="usuario" required>
<br>

<label>CLAVE: </label>
<input type="password" name="clave" placeholder="clave" required>
<br>

<input type="submit" value="INGRESAR">

    </form>
</body>
</html>