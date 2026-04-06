<?php
$conn = new mysqli("localhost", "root", "", "chocolate_organico");
if ($conn->connect_error) {
    die("Error: " . $conn->connect_error);
}
?>