<?php
session_start();

// Hardcode username & password IT
$USERNAME = 'support';
$PASSWORD = 'support2026';

$error = '';

if(isset($_POST['username'], $_POST['password'])){
    if($_POST['username'] === $USERNAME && $_POST['password'] === $PASSWORD){
        $_SESSION['loggedin'] = true;
        header("Location: /dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Monitoring Portal</title>
<style>
body {
    font-family: Arial, sans-serif;
    background:#d3e1ee;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}

.login-box {
    background:#fff;
    padding:30px 25px;
    border-radius:12px;
    width:320px;
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
    text-align:center;
    border:2px solid #cbd5e1;
}

h2 {
    margin-bottom:20px;
    color:#222;
}

input {
    width:90%;
    padding:10px;
    margin:8px 0;
    border-radius:6px;
    border:1px solid #cbd5e1;
    font-size:1em;
}

button {
    width:95%;
    padding:10px;
    margin-top:12px;
    background:#2563eb;
    border:none;
    border-radius:6px;
    color:#fff;
    cursor:pointer;
    font-size:1em;
    transition:opacity 0.2s;
}

button:hover {
    opacity:0.85;
}

.error {
    color:#ef4444;
    font-size:0.9em;
    margin-bottom:10px;
}

.icon {
    width:40px;
    margin-bottom:10px;
}
</style>
</head>
<body>
<div class="login-box">
<img src="https://cdn-icons-png.flaticon.com/128/19011/19011305.png" class="icon" alt="IT Support">
<h2>Login Portal IT</h2>
<?php if($error) echo "<div class='error'>$error</div>"; ?>
<form method="POST">
<input type="text" name="username" placeholder="Username" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<button type="submit">Login</button>
</form>
</div>
</body>
</html>