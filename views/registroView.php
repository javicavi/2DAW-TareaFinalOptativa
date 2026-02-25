<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="./css/styles.css">
    <title>Registro de usuario</title>
</head>
<body>

    <h2>Registro de nuevo usuario</h2>

    <form action="index.php" class="formulario" method="POST">
        <label for="dni">DNI</label>
        <input type="text" id="dni" name="dni" placeholder="12345678A" pattern="^[0-9]{8}[A-Za-z]$" title="Debe contener 8 números y una letra" required><br><br>

        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" placeholder="Rodrigo" minlength="3" title="Debe contener al menos 3 caracteres" required><br><br>

        <label for="apellidos">Apellidos</label>
        <input type="text" id="apellidos" name="apellidos" placeholder="Díaz de Vivar" minlength="3" title="Debe contener al menos 3 caracteres" required><br><br>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="rdv@gmail.com" required><br><br>

        <label for="contrasena">Contraseña</label>
        <input type="password" id="contrasena" name="contrasena" placeholder="******" minlength="3" required><br><br>

        <label for="contrasena2">Confirmar contraseña</label>
        <input type="password" id="contrasena2" name="contrasena2" placeholder="******" required><br><br>

        <input type="submit" name="registro_usuario" value="Enviar">
    </form>

    <form action="index.php" class="formulario" method="POST">
        <input type="submit" name="volver_a_index" value="Volver" class="post-enlace">
    </form>

    <!-- Mensajes de retroalimentación para el usuario -->
    <?php if (!empty($_SESSION['success'])): ?>
        <p class="success"><?= $_SESSION['success'] ?></p>
    <?php endif; ?>

    <?php if (!empty($_SESSION['info'])): ?>
        <p class="info"><?= $_SESSION['info'] ?></p>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <p class="error"><?= $_SESSION['error'] ?></p>
    <?php endif; ?>

    <?php unset($_SESSION['info'], $_SESSION['success'], $_SESSION['error']); ?>

</body>
</html>
