<?php

$conn = new mysqli("mysql","root","root123","formdb");

$name = $_POST['name'];
$email = $_POST['email'];

$conn->query("INSERT INTO users(name,email) VALUES('$name','$email')");

echo "saved";

?>
