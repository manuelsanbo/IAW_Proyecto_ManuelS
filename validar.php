<?php
session_name("EJ3_ManuelS");
session_start();
include("recoge.php");

$user=recoge("user");
$password=recoge("password");

if ($user === "admin" && $password === "P4ssw0rd") {
    $_SESSION["conectado"] = true;
    header("Location:index.php");
}else {
    $_SESSION["conectado"] = false;
    header("Location:conectar.php?aviso=Credenciales erroneas");
}

?>