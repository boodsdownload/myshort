<!DOCTYPE html>
<html>
<head>
<title>Shortlink PRO</title>
</head>
<body style="text-align:center;font-family:Arial">

<h2>🔥 Shortlink Generator</h2>

<input type="text" id="url" placeholder="Masukkan link..." style="width:60%;padding:10px">
<br><br>
<button onclick="generate()">Buat Link</button>

<p id="result"></p>

<script>
async function generate(){
    let url = document.getElementById("url").value;

    let res = await fetch("https://YOUR-WORKER.workers.dev/create", {
        method:"POST",
        body: url
    });

    let data = await res.text();

    document.getElementById("result").innerHTML =
        "<a href='"+data+"' target='_blank'>"+data+"</a>";
}
</script>

</body>
</html>
