<?php
$host = "localhost";
$user = "root"; 
$pass = ""; 
$dbname = "temp_db";
$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
} else {
  echo "Connected to database successfully!<br>";
(isset($-POST['submit']))
  
  $City = $_POST['city_name'];
$temperature = $_POST['temperature'];
$sql = "INSERT INTO tempcollection (City, temperature) VALUES ('$City', '$temperature')";
if (mysqli_query($conn, $sql)) {
  echo "Temperature saved successfully!";

  $select_sql = "SELECT CityID, City, temperature FROM tempcollection";
$result = mysqli_query($conn, $select_sql);

if (mysqli_num_rows($result) > 0) {
  echo "<h2>Temperature Records</h2>";
  echo "<table border='1' cellpadding='8' cellspacing='0'>";
  echo "<tr><th>ID</th><th>City</th><th>Temp (°C)</th></tr>";
  
  // Loop through each row in the result set
  while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row["CityID"] . "</td>";
    echo "<td>" . $row["City"] . "</td>";
    echo "<td>" . $row["temperature"] . "</td>";
    echo "</tr>";
  }
  
  echo "</table>";
} else {
  echo "No temperature records found.";
}

// STEP 8: Close database connection
mysqli_close($conn);
} else {
  echo "Oops, something went wrong.";
}
}

?>
