<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");

echo "<h2>Logs</h2>";
echo "<table border='1'><tr><th>Date</th><th>Input</th><th>Status</th></tr>";

if (file_exists("logs.txt")) {
    foreach (file("logs.txt") as $line) {
        $p = explode("|", $line);
        echo "<tr><td>$p[0]</td><td>$p[1]</td><td>$p[2]</td></tr>";
    }
}

echo "</table>";
?>