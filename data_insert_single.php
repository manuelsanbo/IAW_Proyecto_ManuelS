 <?php
include("config.php");

session_name("EJ3_ManuelS");
session_start();

if (!isset($_SESSION["conectado"]) || $_SESSION["conectado"] != true) {
  header("Location:conectar.php");
  exit;
}

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";

//Insert data in the table MyGuests
$sql = "INSERT INTO mock_data (driver_name, team, nationality, birth_date, car_number, podiums, championships, wins, contract_end_date)
VALUES ('Fernando Alonso', 'Aston Martin F1 Team', 'Spain', '1981-07-29', '14','106', '2', '32', '2026-12-31' )";

if (!mysqli_query($conn, $sql)) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
else {
    echo "New record created successfully";
}

// Close connection
mysqli_close($conn);
?>

