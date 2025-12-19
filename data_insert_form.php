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

<div class="container mt-4" style="max-width: 500px;">
    <form action="insertar.php" method="POST" class="p-3 border rounded shadow-sm">

        <h3 class="mb-4 text-center">Formulario de Pilotos</h3>

        <label class="form-label">Nombre del piloto:</label>
        <input type="text" name="driver_name" class="form-control mb-3" required>

        <label class="form-label">Equipo:</label>
        <input type="text" name="team" class="form-control mb-3" required>

        <label class="form-label">Nacionalidad:</label>
        <input type="text" name="nacionality" class="form-control mb-3" required>

        <label class="form-label">Fecha de nacimiento:</label>
        <input type="text" name="birth_date" class="form-control mb-3" required>

        <label class="form-label">Número de coche:</label>
        <input type="number" name="car_number" class="form-control mb-3" required>

        <label class="form-label">Podios:</label>
        <input type="number" name="podiums" class="form-control mb-3" required>

        <label class="form-label">Campeonatos mundiales:</label>
        <input type="number" name="championships" class="form-control mb-3" required>

        <label class="form-label">Victorias:</label>
        <input type="number" name="wins" class="form-control mb-3" required>

        <label class="form-label">Finalizacion de contrato:</label>
        <input type="text" name="contract_end_date" class="form-control mb-3" required>

        <button type="submit" class="btn btn-primary w-100">Guardar</button>
    </form>
</div>

</body>
</html>
