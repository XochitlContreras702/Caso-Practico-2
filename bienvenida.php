<?php
session_start();

if (isset($_SESSION["usuario"])) {
    $usuario = $_SESSION["usuario"];
} elseif (isset($_COOKIE["usuario"])) {
    $_SESSION["usuario"] = $_COOKIE["usuario"];
    $usuario = $_COOKIE["usuario"];
} else {
    header("Location: Base.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
    <style>
        body { font-family: Arial, sans-serif; background: #e9f7ef; color: #145a32; text-align: center; padding: 50px; }
        h2 { color: #0b5345; }
        a { background: #27ae60; color: white; padding: 10px 15px; }
        a:hover { background: #1e8449; }
    </style>
</head>
<body>
    <h2>Bienvenido, <?php echo $usuario; ?> </h2>
    <p>Oye tu sesion inicio correctamente.</p>
    <a href="Cerrar.php">Cerrar Sesión</a>
</body>
</html>
