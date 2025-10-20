<?php
session_start();

$usuario_valido = "admin";
$clave_valida   = "12345";

$usuario = $_POST["usuario"];
$clave   = $_POST["clave"];

if ($usuario === $usuario_valido && $clave === $clave_valida) {
   
    $_SESSION["usuario"] = $usuario;
    if (isset($_POST["recordar"])) {
        
        setcookie("usuario", $usuario, time() + (7 * 24 * 60 * 60), "/");
    } else {
       
        setcookie("usuario", "", time() - 3600, "/");
    }
    header("Location: bienvenida.php");
    exit();
} else {
    header("Location: Falla.php");
    exit();
}
