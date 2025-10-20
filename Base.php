<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; background: #e9f7ef; text-align: center; padding: 50px; }
        h2 { color: #145a32; }
        form { margin: auto; width: 250px; background: #d5f5e3; padding: 15px; border-radius: 8px; }
        input, button { width: 90%; padding: 8px; margin: 5px 0; border: 1px solid #27ae60; border-radius: 5px; }
        button { background: #27ae60; color: white; border: none; cursor: pointer; }
        button:hover { background: #1e8449; }
    </style>
</head>
<body>
    <h2>Iniciar Sesión</h2>
    <form method="post" action="Validacion.php">
        <input type="text" name="usuario" placeholder="Usuario" required><br>
        <input type="password" name="clave" placeholder="Contraseña" required><br>
        <label>
            <input type="checkbox" name="recordar"> Recuérdame
        </label><br><br>
        <button type="submit">Ingresar</button>
    </form>
</body>
</html>


