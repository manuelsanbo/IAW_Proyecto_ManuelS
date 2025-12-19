<?php
include("config.php");

session_name("EJ3_ManuelS");
session_start();

if (!isset($_SESSION["conectado"]) || $_SESSION["conectado"] != true) {
    header("Location:conectar.php");
    exit;
}

// Create connection (procedural)
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";

// Prepare statement
$stmt = mysqli_prepare($conn, "INSERT INTO mock_data (driver_name, team, nationality, birth_date, car_number, podiums, championships, wins, contract_end_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

// Bind all parameters as strings
mysqli_stmt_bind_param($stmt, "sssssssss", $driver_name, $team, $nationality, $birth_date, $car_number, $podiums, $championships, $wins, $contract_end_date);

// First record: Oscar Piastri
$driver_name = "Oscar Piastri";
$team = "McLaren";
$nationality = "Australia";
$birth_date = "2001-04-06";
$car_number = "81";
$podiums = "26";         
$championships = "0";    
$wins = "7";              
$contract_end_date = "2026-12-31";
mysqli_stmt_execute($stmt);

// Second record: Carlos Sainz Jr
$driver_name = "Carlos Sainz Jr";
$team = "Williams";
$nationality = "Spain";
$birth_date = "1994-09-01";
$car_number = "55";
$podiums = "29";
$championships = "0";
$wins = "4";
$contract_end_date = "2026-12-31";
mysqli_stmt_execute($stmt);

// Third record: Gabriel Bortoleto
$driver_name = "Gabriel Bortoleto";
$team = "Sauber";
$nationality = "Brazil";
$birth_date = "2004-10-14";
$car_number = "5";
$podiums = "0";
$championships = "0";
$wins = "0";
$contract_end_date = "2027-12-31";
mysqli_stmt_execute($stmt);

echo "New records created successfully with real drivers (all values as strings)";

// Close statement and connection
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
