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

$sql = "SELECT stocks.rank, stocks.symbol, industry.industryDescription, 
industry.industryCode, stocks.sectorAndIndustry, stocks.companyName, stocks.price, stocks.marketCap 
FROM stocks Join industry ON industry.industryCode=stocks.sectorAndIndustry";
// Execute the SQL query
$result = $conn->query($sql);

// Process the result set
if ($result->num_rows > 0) {
  // Output data of each row
  while($row = $result->fetch_assoc()) {
    if($row["marketCap"] > 8000000000 && $row["industryDescription"] == "Semiconductors"){
     echo "Rank: " 
    . $row["rank"]
    . " - Symbol: " 
    . $row["symbol"]
    . " - Industry-Name: " 
    . $row["industryDescription"]
    . " - Company-Name: " 
    . $row["companyName"]
    . " - Price: " 
    . $row["price"]
    . " - MarketCap: " 
    . $row["marketCap"]. "\r\n"; 
    }
    
  }
} else {
  echo "0 results";
}

$conn->close();
?> 