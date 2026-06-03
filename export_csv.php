<?php
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=logs.csv");

echo "Date,Input,Status\n";

if (file_exists("logs.txt")) {
    foreach (file("logs.txt") as $line) {
        echo str_replace("|", ",", $line);
    }
}
?>