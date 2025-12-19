<?php
include("config.php");

session_name("EJ3_ManuelS");
session_start();

if (!isset($_SESSION["conectado"]) || $_SESSION["conectado"] != true) {
  header("Location:conectar.php");
  exit;
}

include("recoge.php");

$driver_name = recoge("driver_name");
$team = recoge("team");
$nationality = recoge("nationality");
$birth_date = recoge("birth_date");
$car_number = recoge("car_number");
$podiums = recoge("podiums");
$championships = recoge("championships");
$wins = recoge("wins");
$contract_end_date = recoge("contract_end_date");

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";

// Insert data into mock_data table
$sql = "INSERT INTO mock_data 
(driver_name, team, nationality, birth_date, car_number, podiums, championships, wins, contract_end_date)
VALUES 
('$driver_name', '$team', '$nationality', '$birth_date', '$car_number', '$podiums', '$championships', '$wins', '$contract_end_date')";

if (!mysqli_query($conn, $sql)) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
} else {
    echo "New driver inserted successfully: " . $driver_name;
}

// Close connection
mysqli_close($conn);
?>
