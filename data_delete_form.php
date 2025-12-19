<?php
include("cabecera.html");
?>
<body>

<?php
include("config.php");

session_name("EJ3_ManuelS");
session_start();

if (!isset($_SESSION["conectado"]) || $_SESSION["conectado"] != true) {
    header("Location:conectar.php");
    exit;
}

include("recoge.php");
?>

<div class="container mt-4" style="max-width: 400px;">
    <form action="borrar_driver_name.php" method="POST" class="p-3 border rounded shadow-sm">

        <h3 class="mb-3 text-center">Introduce un nombre:</h3>

        <p>
            Nombre: <input type="text" name="driver_name" class="form-control">
        </p>

        <button type="submit" class="btn btn-primary w-100">Guardar</button>
    </form>
</div>

</body>
</html>
