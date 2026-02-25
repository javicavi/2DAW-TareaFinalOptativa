<?php

// Cierre de la sesión del usuario
session_unset();
session_destroy();
header("Location: index.php");
exit;