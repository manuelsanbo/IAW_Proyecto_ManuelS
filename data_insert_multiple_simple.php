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

// Prepare the multiple query
$sql = "INSERT INTO mock_data (driver_name, team, nationality, birth_date, car_number, podiums, championships, wins, contract_end_date) VALUES ('Siobhan Sandiford', 'Linkbuzz', 'Netherlands', '1996-03-28', 41, 17, 0, 47, '2026-05-26');";
$sql .= "INSERT INTO mock_data (driver_name, team, nationality, birth_date, car_number, podiums, championships, wins, contract_end_date) VALUES ('Nomi Smithson', 'JumpXS', 'China', '1998-10-06', 99, 45, 5, 7, '2026-04-08');";
$sql .= "INSERT INTO mock_data (driver_name, team, nationality, birth_date, car_number, podiums, championships, wins, contract_end_date) VALUES ('Bayard Lyenyng', 'Feedmix', 'Russia', '1989-02-12', 60, 55, 4, 36, '2026-08-31');";

if (mysqli_multi_query($conn, $sql)) {
  echo "New records created successfully";
} else {
  echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?> 
