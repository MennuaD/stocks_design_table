<?php 
class DBUtil{


private $servername = "localhost";
private $username = "root";
private $password = "";
private $dbname = "cst2409-stocks";
private $conn;

public static $CR = "\r\n";

public function __construct(){
    $this->conn = new mysqli($this->servername, $this->username, $this->password, $this->dbname);

    if ($this->conn->connect_error) {
        die("Connection failed: " . $this->conn->connect_error);
    }

    //echo "We are alive " . self::RETURN;
    //print_r($this->conn);
}


public function query($query){

// Execute the SQL query
$result = $this->conn->query($query);
$rows = [];

// Process the result set
if ($result->num_rows > 0) {
  // Output data of each row
  while($row = $result->fetch_assoc()) {
    $rows[] = $row;
     
  }
} else {
 // echo "0 results";
}

   // echo "echo QUERY: $query " . self::RETURN;
    return $rows;

}

public function __destruct(){
  //  echo "Closing connection " . self::RETURN;
    $this->conn->close();

}

}

?>