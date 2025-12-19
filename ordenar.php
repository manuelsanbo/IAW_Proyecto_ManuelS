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
    <form action="select_order.php" method="POST" class="p-3 border rounded shadow-sm">

        <h3 class="mb-4 text-center">Ordenar</h3>

        <label class="form-label">Orden:</label>
        <select name="orden" class="form-select mb-3">
            <option value="ASC" selected>Ascendente</option>
            <option value="DESC">Descendente</option>
        </select>

        <button type="submit" class="btn btn-primary w-100">Guardar</button>
    </form>
</div>

</body>
</html>
