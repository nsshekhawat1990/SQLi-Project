<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body {
    background:#f4f4f4;
    font-family:Arial;
}
.box {
    width:320px;
    margin:120px auto;
    background:white;
    padding:25px;
    text-align:center;
    box-shadow:0px 5px 15px rgba(0,0,0,0.2);
    border-radius:10px;
}
input {
    width:90%;
    padding:10px;
    margin:10px 0;
}
button {
    width:95%;
    padding:10px;
    background:#4facfe;
    color:white;
    border:none;
}
button:hover {
    background:#007bff;
}
</style>
</head>

<body>
<div class="box">
<h2>Login</h2>

<form action="login_secure.php" method="POST">
<input name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button>Login</button>
</form>

</div>
</body>
</html>