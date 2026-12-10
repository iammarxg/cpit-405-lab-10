<?php
// Name: Ammar Alghamdi
// Student ID: XXXXXXX
// Lab 10 - Part 3: Connect to the database and list all databases

$host = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully<br><br>";

$result = $conn->query("SHOW DATABASES;");

echo "<b>Databases:</b><br>";
while ($row = $result->fetch_assoc()) {
    echo $row["Database"] . "<br>";
}

$conn->close();
?>
