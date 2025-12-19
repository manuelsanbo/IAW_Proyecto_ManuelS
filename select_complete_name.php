<?php
include("config.php");

session_name("EJ3_ManuelS");
session_start();

if (!isset($_SESSION["conectado"]) || $_SESSION["conectado"] != true) {
  header("Location:conectar.php");
  exit;
}

include("recoge.php");

$driver_name=recoge("driver_name");

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";

//Lanzamos la consulta
$sql = "SELECT driver_name, team, nationality, birth_date, car_number, podiums, championships, wins, contract_end_date FROM mock_data WHERE driver_name='$driver_name'";
$result = mysqli_query($conn, $sql);

if ($result==false) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
elseif (mysqli_num_rows($result) > 0) {

  // Convertir el resultado a un array asociativo
  $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

  // Recorrer con foreach
  foreach ($rows as $row) {
    echo "Driver: " . $row["driver_name"] . " - Team: " . $row["team"] . " - Nationality: " . $row["nationality"] . " - Birth date: " . $row["birth_date"] . " - Car number: " . $row["car_number"] . " - Podiums: " . $row["podiums"] . " - Championships: " . $row["championships"] . " - Wins: " . $row["wins"] . " - Contract until: " . $row["contract_end_date"] . "<br>";
}

} else {
  echo "0 results";
}

// Close connection
mysqli_close($conn);
?>

