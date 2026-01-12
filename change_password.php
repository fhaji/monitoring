<?php
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
    header("Location: login.php");
    exit;
}

$message = '';
$configFile = __DIR__.'/config.php';
$config = include $configFile;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newUser = trim($_POST['username'] ?? '');
    $newPass = trim($_POST['password'] ?? '');

    if ($newUser && $newPass) {
        $hash = password_hash($newPass, PASSWORD_DEFAULT);
        $content = "<?php\nreturn [\n    'username' => '$newUser',\n    'password' => '$hash'\n];";
        if(file_put_contents($configFile, $content)){
            $message = "Username & password berhasil diganti. Silakan login ulang...";
            session_destroy();
            header("Refresh:2; url=login.php");
        } else {
            $message = "Gagal menyimpan data! Cek permission file config.php";
        }
    } else {
        $message = "Username atau password baru tidak boleh kosong!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ganti Password</title>
<style>
body { font-family: Arial,sans-serif; background:#d3e1ee; display:flex; justify-content:center; align-items:center; height:100vh; margin:0;}
.box { background:#fff; padding:30px; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.15); width:350px;}
h2 { text-align:center; margin-bottom:20px;}
input { width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:6px;}
button { width:100%; padding:10px; background:#007bff; color:white; border:none; border-radius:6px; cursor:pointer;}
button:hover { background:#0056b3;}
.message { text-align:center; color:green; margin-bottom:10px;}
</style>
</head>
<body>
<div class="box">
<h2>Ganti Username & Password</h2>
<?php if($message) echo "<p class='message'>$message</p>"; ?>
<form method="POST">
    <input type="text" name="username" placeholder="Username baru" required>
    <input type="password" name="password" placeholder="Password baru" required>
    <button type="submit">Ganti Password</button>
</form>
</div>
</body>
</html>