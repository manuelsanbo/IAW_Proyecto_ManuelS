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
    <form action="update_driver_name_podiums.php" method="POST" class="p-3 border rounded shadow-sm">

        <h3 class="mb-4 text-center">Introduce un piloto y número de podios para actualizar:</h3>

        <label class="form-label">Nombre:</label>
        <input type="text" name="driver_name" class="form-control mb-3">

        <label class="form-label">Podios:</label>
        <input type="number" name="podiums" class="form-control mb-3">

        <button type="submit" class="btn btn-primary w-100">Guardar</button>
    </form>
</div>

</body>
</html>
