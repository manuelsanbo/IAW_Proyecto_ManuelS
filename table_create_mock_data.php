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

// sql to create table
$sql = "CREATE TABLE mock_data (
	driver_name VARCHAR(50),
	team VARCHAR(50),
	nationality VARCHAR(50),
	birth_date DATE,
	car_number INT,
	podiums INT,
	championships INT,
	wins INT,
	contract_end_date DATE
)";

if (mysqli_query($conn, $sql)==false) {
  echo "Error creating table: " . mysqli_error($conn);
} else {
  echo "Table MyGuests created successfully";
}

// Close connection
mysqli_close($conn);
?> 
