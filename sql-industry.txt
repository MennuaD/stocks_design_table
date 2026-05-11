<?php

 //connect root@localhost:3306;

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cst2409-stocks";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT industryCode, industryDescription FROM industry";
// Execute the SQL query
$result = $conn->query($sql);

// Process the result set
if ($result->num_rows > 0) {
  // Output data of each row
  while($row = $result->fetch_assoc()) {
     echo "Code: " 
    . $row["industryCode"]
    . " - Industry-Name: " 
    . $row["industryDescription"]. "\r\n";     
  }
} else {
  echo "0 results";
}

$conn->close();
?> 