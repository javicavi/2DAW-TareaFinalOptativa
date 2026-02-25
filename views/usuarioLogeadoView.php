<?php
    require __DIR__ . '/header.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Enviar PDF por correo</title>
</head>
<body>

    <h2>Generar PDF y enviar por correo</h2>

    <form action="index.php" method="POST">
        <label>Email destino:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br><br>

        <label>Apellidos:</label><br>
        <input type="text" name="apellidos" required><br><br>

        <label>Localidad:</label><br>
        <input type="text" name="localidad" required><br><br>

        <button type="submit" name="enviar">Enviar PDF por correo</button>
    </form>

    <p style="color: green;font-weight: bold;">
        <?php
            // Mostrar un mensaje de retroalimentación al usuario al enviar el correo
            if (isset($datos)) {
                echo $datos;
            }
        ?>
    </p>

</body>
</html>