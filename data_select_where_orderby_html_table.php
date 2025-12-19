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

// Execute the query ordered by driver_name
$sql = "SELECT driver_name, team, nationality, birth_date, car_number, podiums, championships, wins, contract_end_date 
        FROM mock_data 
        ORDER BY driver_name";

$result = mysqli_query($conn, $sql);

if ($result == false) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
} elseif (mysqli_num_rows($result) > 0) {

    // Convert result to an associative array for foreach
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

    // Display results in an HTML table
    echo "<table border='1'>
            <tr>
                <th>Driver</th>
                <th>Team</th>
                <th>Nationality</th>
                <th>Birth Date</th>
                <th>Car Number</th>
                <th>Podiums</th>
                <th>Championships</th>
                <th>Wins</th>
                <th>Contract Until</th>
            </tr>";

    foreach ($rows as $row) {
        echo "<tr>
                <td>".$row["driver_name"]."</td>
                <td>".$row["team"]."</td>
                <td>".$row["nationality"]."</td>
                <td>".$row["birth_date"]."</td>
                <td>".$row["car_number"]."</td>
                <td>".$row["podiums"]."</td>
                <td>".$row["championships"]."</td>
                <td>".$row["wins"]."</td>
                <td>".$row["contract_end_date"]."</td>
              </tr>";
    }

    echo "</table>";

} else {
    echo "0 results";
}

// Close connection
mysqli_close($conn);
?>
