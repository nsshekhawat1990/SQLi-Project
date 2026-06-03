<?php
session_start();
include("db.php");

// SQLi Detection
function detectSQLi($input) {
    $patterns = [
        "' OR '1'='1",
        "'--",
        "UNION SELECT",
        "DROP",
        " OR 1=1"
    ];

    foreach ($patterns as $p) {
        if (stripos($input, $p) !== false) {
            return true;
        }
    }
    return false;
}

// Logging
function logEntry($input, $status) {
    $entry = date("Y-m-d H:i:s") . "|" . $input . "|" . $status . "\n";
    file_put_contents("logs.txt", $entry, FILE_APPEND);
}

$username = $_POST['username'];
$password = $_POST['password'];

// Detect attack
if (detectSQLi($username) || detectSQLi($password)) {
    logEntry($username, "ATTACK");
    die("<h3 style='color:red;text-align:center;'>⚠ SQL Injection Detected</h3>");
}

// Secure Query
$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {

    if (password_verify($password, $row['password'])) {
        $_SESSION['user'] = $username;
        logEntry($username, "SUCCESS");
        header("Location: dashboard.php");
    } else {
        logEntry($username, "FAILED");
        echo "<h3 style='color:red;text-align:center;'>Invalid Password</h3>";
    }

} else {
    logEntry($username, "FAILED");
    echo "<h3 style='color:red;text-align:center;'>User Not Found</h3>";
}
?>