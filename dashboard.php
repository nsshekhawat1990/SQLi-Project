<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");

$attacks = 0;
$success = 0;

if (file_exists("logs.txt")) {
    foreach (file("logs.txt") as $line) {
        $p = explode("|", $line);
        if (isset($p[2])) {
            if (trim($p[2]) == "ATTACK") $attacks++;
            if (trim($p[2]) == "SUCCESS") $success++;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body { font-family:Arial; background:#f4f4f4; }
.top { background:#333; color:white; padding:15px; }
.container { padding:20px; }
.card {
    display:inline-block;
    padding:20px;
    margin:10px;
    background:white;
    box-shadow:0px 5px 10px rgba(0,0,0,0.2);
}
a { margin:10px; }
</style>
</head>

<body>

<div class="top">
Welcome <?php echo $_SESSION['user']; ?>
<a href="logout.php" style="color:red;float:right;">Logout</a>
</div>

<div class="container">

<div class="card">Attacks: <?php echo $attacks; ?></div>
<div class="card">Success: <?php echo $success; ?></div>

<br>

<a href="logs.php">View Logs</a>
<a href="export_csv.php">Download CSV</a>

<canvas id="chart"></canvas>

</div>

<script>
new Chart(document.getElementById("chart"),{
type:'bar',
data:{
labels:['Attacks','Success'],
datasets:[{data:[<?php echo $attacks ?>,<?php echo $success ?>]}]
}
});
</script>

</body>
</html>