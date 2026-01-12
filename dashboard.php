<?php
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
    header("Location: login.php");
    exit;
}

// Logout message
$logout_msg = '';
if(isset($_GET['logout']) && $_GET['logout'] === 'success'){
    $logout_msg = '✅ Logout berhasil!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Monitoring Portal</title>
<link rel="icon" href="https://cdn-icons-png.flaticon.com/128/14320/14320344.png" type="image/png">
<style>
body { font-family: Arial,sans-serif; background:#d3e1ee; margin:0; padding:40px;}
header { display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; }
header h1 { display:flex; align-items:center; font-size:22px; color:#222; margin:0; }
header img { width:32px; margin-right:8px; }

.menu button {
    background:#ef4444;
    color:white;
    border:none;
    padding:8px 15px;
    font-weight:bold;
    border-radius:5px;
    cursor:pointer;
}
.menu button:hover { background:#b91c1c; }

.container { max-width:900px; margin:auto; display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:20px; }

.card {
    background:#fff;
    border-radius:8px;
    padding:20px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    border:2px solid #cbd5e1; /* border kotak */
    transition: transform 0.2s, box-shadow 0.2s;
}
.card:hover { transform:translateY(-5px); box-shadow:0 8px 20px rgba(0,0,0,0.12);}
.card h2 { margin-top:0; color:#333;}
.card p { color:#666; font-size:14px;}
.card a { display:inline-block; margin-top:15px; padding:10px 15px; background:#007bff; color:white; text-decoration:none; border-radius:4px; font-size:14px; }
.card a:hover { background:#0056b3; }

.logout-box { max-width:400px; margin:20px auto; padding:15px; background:#fee2e2; border:1px solid #f87171; border-radius:6px; text-align:center; color:#b91c1c; font-weight:bold; font-size:14px; }

footer { text-align:center; margin-top:40px; font-size:0.9em; color:#0c0b0b; }

</style>
<script>
function logoutConfirm() {
    if(confirm("⚠️ Apakah yakin ingin logout?")){
        window.location.href = "logout.php?from=dashboard";
    }
}
</script>
</head>
<body>

<header>
<h1><img src="https://cdn-icons-png.flaticon.com/128/19011/19011305.png" alt="IT Support"> Monitoring Portal IT Support</h1>
<div class="menu">
    <button onclick="logoutConfirm();">Logout</button>
</div>
</header>

<?php if($logout_msg !== ''): ?>
<div class="logout-box"><?php echo $logout_msg; ?></div>
<?php endif; ?>

<div class="container">
    <div class="card">
        <h2>SmokePing</h2>
        <p>Network latency & packet loss monitoring.</p>
        <a href="/smokeping.php" target="_blank">Open SmokePing</a>
    </div>

    <div class="card">
        <h2>Grafana</h2>
        <p>System metrics & visualization dashboard.</p>
        <a href="http://192.168.0.245:3000" target="_blank">Open Grafana</a>
    </div>

    <div class="card">
        <h2>Proxmox Server</h2>
        <p>System Server Proxmox.</p>
        <a href="http://192.168.0.2:8006" target="_blank">Open Proxmox Server</a>
    </div>

    <div class="card">
        <h2>Download Tools</h2>
        <p>Page of downloading tools IT</p>
        <a href="http://192.168.0.124/download/index.php" target="_blank">Open Download Page</a>
    </div>
</div>

<footer>
Maintained by <b>Team IT Support</b> Mansur & Faishal | Copyright 2026
</footer>

</body>
</html>