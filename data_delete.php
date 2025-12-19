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

// SQL to delete a record (by driver_name)
$sql = "DELETE FROM mock_data WHERE driver_name='Gabriel Bortoleto'";

if (!mysqli_query($conn, $sql)) {
    echo "Error deleting record: " . mysqli_error($conn);
} elseif (mysqli_affected_rows($conn) == 0) { // Record doesn't exist
    echo "Record doesn't exist. Impossible to delete it.";
} else {
    echo "Record deleted successfully";
}

// Close connection
mysqli_close($conn);
?>
