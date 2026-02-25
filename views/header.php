<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="./css/styles.css">
</head>
<body>

    <header>
        <span>Usuario: </span> <?php echo $_SESSION['nombre'] ?>

        <form action="index.php" method="post" onsubmit="return confirm('¿Está seguro de que desea cerrar la sesión?');">
            <input type="submit" name="cerrar_sesion" value="Cerrar sesión">
        </form>
    </header>

    <hr>

</body>
</html>