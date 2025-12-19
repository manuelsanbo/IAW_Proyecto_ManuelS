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

$sql = "UPDATE mock_data SET wins='33' WHERE driver_name='Fernando Alonso'";

if (!mysqli_query($conn, $sql)) {
  echo "Error updating record: " . mysqli_error($conn);
}elseif (mysqli_affected_rows($conn)==0){ //Ese id no existe

    echo "Record doesn't exist. Impossible to update it.";} else {
  echo "Record updated successfully";
}

// Close connection
mysqli_close($conn);
?>

