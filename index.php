<?php
session_name("EJ3_ManuelS");
session_start();

if (!isset($_SESSION["conectado"]) || $_SESSION["conectado"] != true) {
    header("Location:conectar.php");
    exit;
}

include("cabecera.html");
?>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Pilotos de Formula 1</a>
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="data_insert_form.php">Insertar datos</a></li>
            <li class="nav-item"><a class="nav-link" href="data_select_where_form.php">Busqueda de nombre completo</a></li>
            <li class="nav-item"><a class="nav-link" href="data_update_form.php">Actualizar podios</a></li>
            <li class="nav-item"><a class="nav-link" href="data_delete_form.php">Borrar registro</a></li>
            <li class="nav-item"><a class="nav-link" href="ordenar.php">Ordenar</a></li>
        </ul>
    </div>
</nav>


<div class="container">
    <h2 class="mb-4 text-center">Menú de Acciones</h2>

    <ol class="list-group list-group-numbered">
    <li class="list-group-item"><a href="db_connect.php" class="text-decoration-none">Conectar</a></li>
        <li class="list-group-item"><a href="db_create.php" class="text-decoration-none">Crear la base de datos (conecto, creo, desconecto)</a></li>
        <li class="list-group-item"><a href="db_drop.php" class="text-decoration-none">Borrar la base de datos (conecto, borro, desconecto)</a></li>
        <li class="list-group-item"><a href="table_create_mock_data.php" class="text-decoration-none">Crear tabla mock_data (conecto, creo, desconecto)</a></li>
        <li class="list-group-item"><a href="table_check_exists.php" class="text-decoration-none">Verificar la existencia de la tabla mock_data (conecto, consulto, desconecto)</a></li>
        <li class="list-group-item"><a href="table_drop.php" class="text-decoration-none">Borrar tabla mock_data (conecto, borro, desconecto)</a></li>
        <li class="list-group-item"><a href="data_insert_form.php" class="text-decoration-none">Insertar datos mediante formulario (registro único) (conecto, inserto, desconecto)</a></li>
        <li class="list-group-item"><a href="data_insert_single.php" class="text-decoration-none">Insertar datos (registro único) (conecto, inserto, desconecto)</a></li>
        <li class="list-group-item"><a href="data_insert_single_get_last_id.php" class="text-decoration-none">Insertar datos (registro único) y Obtener último piloto insertado (conecto, inserto, consulto último id, desconecto)</a></li>
        <li class="list-group-item"><a href="data_insert_multiple_simple.php" class="text-decoration-none">Insert multiple data sin preparar (conecto, ejecuto x3, desconecto)</a></li>
        <li class="list-group-item"><a href="data_insert_multiple_prepared.php" class="text-decoration-none">Insert multiple data (conecto, preparo, ejecuto x3, desconecto)</a></li>
        <li class="list-group-item"><a href="data_count.php" class="text-decoration-none">Contar los registros de la tabla (conecto, select, desconecto)</a></li>
        <li class="list-group-item"><a href="data_select_where_form.php" class="text-decoration-none">Busqueda de nombre completo mediante formulario</a></li>
        <li class="list-group-item"><a href="data_select_all.php" class="text-decoration-none">Visualizar todos los datos (conecto, select, desconecto)</a></li>
        <li class="list-group-item"><a href="data_select_where.php" class="text-decoration-none">Visualizar los datos cuyo team es Aston Martin F1 Team (conecto, select where, desconecto)</a></li>
        <li class="list-group-item"><a href="ordenar.php" class="text-decoration-none">Ordenar ascendente o descendente mediante formulario</a></li>
        <li class="list-group-item"><a href="data_select_orderby.php" class="text-decoration-none">Visualizar los datos ordenados por driver_name (conecto, select orderby, desconecto)</a></li>
        <li class="list-group-item"><a href="data_select_where_orderby_html_table.php" class="text-decoration-none">Visualizar datos filtrados y ordenados en tabla HTML (conecto, select where orderby, desconecto)</a></li>
        <li class="list-group-item"><a href="data_delete.php" class="text-decoration-none">Borrar el piloto Gabriel Bortoleto (conecto, delete, desconecto)</a></li>
        <li class="list-group-item"><a href="data_delete_form.php" class="text-decoration-none">Borrar el piloto introducido en formulario</a></li>
        <li class="list-group-item"><a href="data_update.php" class="text-decoration-none">Actualizar las victorias de Fernando Alonso (conecto, update, desconecto)</a></li>
        <li class="list-group-item"><a href="data_update_form.php" class="text-decoration-none">Actualizar los podios del piloto introducido mediante formulario</a></li>
</div>

</body>
