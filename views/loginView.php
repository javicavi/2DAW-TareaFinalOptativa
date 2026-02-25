<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="./css/styles.css">
    <title>Login</title>
</head>
<body>

    <h2>Login de usuario</h2>

    <form action="index.php" method="POST">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required><br><br>

        <label for="contrasena">Contraseña</label>
        <input type="password" id="contrasena" name="contrasena" required><br><br>

        <input type="submit" name="login" value="Iniciar sesión">
    </form>

    <form action="index.php" method="POST">
        <input type="submit" name="login_a_registroView" value="Registro" class="post-enlace">
    </form>

    <form action="index.php" method="post">
        <input type="submit" name="login_a_reenviarView" value="Reenviar email de confirmación" class="post-enlace">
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
