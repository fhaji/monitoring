<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Upload File ke Download Center</title>
<link rel="icon" href="https://cdn-icons-png.flaticon.com/128/14320/14320344.png" type="image/png">
<style>
body {
    font-family: Arial, sans-serif;
    background:#d3e1ee;
    margin:0;
    padding:40px;
    display:flex;
    justify-content:center;
}

.upload-box {
    background:#fff;
    width:420px;
    padding:30px 25px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
    border:2px solid #cbd5e1;
    text-align:center;
}

h3 {
    color:#222;
    margin-bottom:20px;
}

input[type="file"] {
    width:90%;
    padding:8px;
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

.bar {
    width:100%;
    background:#e2e8f0;
    border-radius:5px;
    overflow:hidden;
    margin-top:10px;
}

.bar div {
    height:20px;
    width:0%;
    background: linear-gradient(90deg,#2563eb,#22c55e);
    text-align:center;
    line-height:20px;
    color:#fff;
    font-weight:bold;
    transition: width 0.3s, background 0.3s;
}

#status {
    margin-top:10px;
    font-size:0.9em;
    color:#111;
}

.tip {
    font-size:0.85em;
    color:#64748b;
    margin-top:5px;
}
</style>
</head>
<body>

<div class="upload-box">
    <h3>📤 Upload File</h3>

    <input type="file" id="file"><br>
    <button onclick="upload()">Upload</button>

    <div class="bar"><div id="progress">0%</div></div>
    <p id="status"></p>

    <button onclick="window.location.href='/download/index.php'" style="margin-top:15px;">📂 Lihat File Download</button>

    <p class="tip">
        Harap upload file berekstensi <b>7z, rar, zip</b>. Max 100Mb.
    </p>
        <p class="tip">
        Gunakan <b>WinSCP</b> jika lebih dari 100Mb.
    </p>
    
</div>

<script>
function upload() {
    let fileInput = document.getElementById("file");
    let file = fileInput.files[0];
    let progressBar = document.getElementById("progress");
    let status = document.getElementById("status");

    if (!file) {
        status.innerText = "❌ Silakan pilih file dulu!";
        return;
    }

    progressBar.style.width = "0%";
    progressBar.style.background = "linear-gradient(90deg,#2563eb,#22c55e)";
    progressBar.innerText = "0%";
    status.innerText = "";

    let form = new FormData();
    form.append("file", file);

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "upload.php", true);

    xhr.upload.onprogress = function(e) {
        if(e.lengthComputable){
            let percent = Math.round((e.loaded / e.total) * 100);
            progressBar.style.width = percent + "%";
            progressBar.innerText = percent + "%";
        }
    };

    xhr.onerror = function() {
        progressBar.style.background = "#ef4444";
        status.innerText = "❌ Upload gagal karena koneksi bermasalah.";
    };

    xhr.onload = function() {
        let res = xhr.responseText.trim();
        status.innerText = res;

        if(xhr.status == 200 && res.includes("✅")){
            progressBar.style.width = "100%";
            progressBar.style.background = "#22c55e";
            fileInput.value = "";
        } else {
            progressBar.style.background = "#ef4444";
        }
    };

    xhr.send(form);
}
</script>


</body>

</html>