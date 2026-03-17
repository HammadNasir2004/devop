<?php

$conn = new mysqli("mysql-service","root","root123","formdb");

$result = $conn->query("SELECT * FROM users");

$data = [];

while($row=$result->fetch_assoc()){
$data[] = $row;
}

echo json_encode($data);

?>
