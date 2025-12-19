<?php
include("config.php");

session_name("EJ3_ManuelS");
session_start();

if (!isset($_SESSION["conectado"]) || $_SESSION["conectado"] != true) {
    header("Location:conectar.php");
    exit;
}

include("recoge.php");

// Get order from form
$orden = recoge("orden");

// Validate order
if ($orden != "ASC" && $orden != "DESC") {
    $orden = "ASC";
}

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";

// Execute the query with dynamic order
$sql = "SELECT driver_name, team, nationality, birth_date, car_number, podiums, championships, wins, contract_end_date 
        FROM mock_data 
        ORDER BY driver_name $orden";

$result = mysqli_query($conn, $sql);

if ($result == false) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
} elseif (mysqli_num_rows($result) > 0) {
    // Convert the result to an associative array
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

    // For debugging: display raw array
    print "<pre>";
    print_r($rows);
    print "</pre>";

    // Iterate using foreach
    foreach ($rows as $row) {
      echo "Driver: " . $row["driver_name"] . " - Team: " . $row["team"] . " - Nationality: " . $row["nationality"] . " - Birth date: " . $row["birth_date"] . " - Car number: " . $row["car_number"] . " - Podiums: " . $row["podiums"] . " - Championships: " . $row["championships"] . " - Wins: " . $row["wins"] . " - Contract until: " . $row["contract_end_date"] . "<br>";
  }
} else {
    echo "0 results";
}

// Close connection
mysqli_close($conn);
?>