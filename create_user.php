<?php
include("db.php");

$username = "admin";
$password = password_hash("1234", PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();

echo "User Created!";
?>