<?php
include("cabecera.html");
?>
<body>
<?php
session_name("EJ3_ManuelS");
session_start();
include("recoge.php");
$aviso=recoge("aviso");

print "<p style=color:red;>$aviso</p>";

?>
<form action="validar.php" method="post">
    <h2 class="mb-3 text-center">Escriba su nombre de usuario y contraseña</h2>

    <p>
        Usuario: 
        <input type="text" name="user" class="form-control" required>
    </p>

    <p>
        Contraseña: 
        <input type="password" name="password" class="form-control" required>
    </p>

    <input type="submit" value="Enviar" class="btn btn-primary w-100">
</form>



</body>
</html>