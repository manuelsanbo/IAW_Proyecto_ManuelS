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

#Datos a insertar
$driver_name = 'Max Verstappen';
$team = 'RedBull';
$nationality = 'Netherlands';
$birth_date = '1997-09-30';
$car_number = '3';
$podiums = '127';
$championships = '4';
$wins = '71';
$contract_end_date = '2028-12-31';


//Insert data in the table MyGuests
$sql = "INSERT INTO mock_data (driver_name, team, nationality, birth_date, car_number, podiums, championships, wins, contract_end_date)
VALUES ('$driver_name', '$team', '$nationality', '$birth_date', '$car_number', '$podiums', '$championships', '$wins', '$contract_end_date')";

if (mysqli_query($conn, $sql)==false) {
   echo "Error: " . $sql . "<br>" . mysqli_error($conn);
  
} else {
  echo "New record created successfully. <br> Piloto insertado: " . $driver_name;
}

// Close connection
mysqli_close($conn);
?> 
