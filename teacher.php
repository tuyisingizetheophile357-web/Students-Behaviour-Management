


<!DOCTYPE html>
<html lang="rw">
<head>
<meta charset="UTF-8">
<title>ETEFOP TSS RUHENGERI - Official Weekend Letter</title>
<style>
    body{
        font-family: Arial, sans-serif;
        background:#e9eef3;
        padding:20px;
    }
    .container{
        background:white;
        padding:20px;
        border-radius:10px;
        width:520px;
        margin:auto;
        box-shadow:0 0 10px rgba(0,0,0,0.2);
    }
    h2{
        text-align:center;
        color:#003366;
        text-transform:uppercase;
    }
    label{
        font-weight:bold;
        margin-top:10px;
        display:block;
        color:#00305f;
    }
    input, select, textarea{
        width:100%;
        padding:10px;
        border-radius:5px;
        border:1px solid #bbb;
        margin-top:5px;
    }
    button{
        background:#003366;
        color:white;
        border:none;
        padding:12px;
        width:100%;
        border-radius:5px;
        cursor:pointer;
        font-size:17px;
        margin-top:10px;
    }
    #letter{
        display:none;
        background:white;
        padding:30px;
        width:650px;
        margin:40px auto;
        border-radius:10px;
        box-shadow:0 0 10px rgba(0,0,0,0.2);
    }
    .logo{
        text-align:center;
        margin-bottom:20px;
    }
</style>
</head>
<body>

<div class="container">
    <h2>ETEFOP TSS RUHENGERI - LETTER FORM</h2>

    <label>Izina ry'umunyeshuri</label>
    <input type="text" id="name">

    <label>Icyiciro / Level</label>
    <input type="text" id="level">

    <label>Umubare w'umubyeyi (+250...)</label>
    <input type="text" id="parent" placeholder="+2507...">

    <label>Icyo asabira</label>
    <select id="reason">
        <option>Weekend</option>
        <option>Disciplinary Weekend</option>
        <option>Event Permission</option>
        <option>Special Permission</option>
    </select>

    <label>Amakosa cyangwa Impamvu</label>
    <textarea id="details" rows="4" placeholder="Urugero: Yasohotse mu kigo nta ruhushya, yakererewe mu masomo..."></textarea>

    <label>Itariki</label>
    <input type="date" id="date">

    <button onclick="generateLetter()">Generate Letter</button>
</div>

<div id="letter">
    <div class="logo">
        <h2>ETEFOP TSS RUHENGERI</h2>
        <hr>
    </div>

    <p id="content"></p>

    <button onclick="window.print()">Print Letter</button>
</div>

<script>
    function generateLetter(){
        let name = document.getElementById("name").value;
        let level = document.getElementById("level").value;
        let parent = document.getElementById("parent").value;
        let reason = document.getElementById("reason").value;
        let details = document.getElementById("details").value;
        let date = document.getElementById("date").value;

        let letterText = `
        <b>Itariki:</b> ${date}<br><br>

        Ku mubyeyi / Umwishingizi wa <b>${name}</b>:<br><br>

        Tubamenyeshaga ko umwana wanyu wo muri <b>${level}</b> ahawe 
        <b>${reason}</b> kubera ibi bikurikira:<br><br>

        <b>Amakosa / Impamvu:</b><br>
        ${details}<br><br>

        <b>Telephone y'umubyeyi:</b> ${parent}<br><br>

        Murasabwa gukurikirana imyitwarire ye no kudufasha mu burere bwe.
        <br><br>

        <b>Umuyobozi wa ETEFOP TSS RUHENGERI</b><br>
        (Signature)
        `;

        document.getElementById("content").innerHTML = letterText;
        document.getElementById("letter").style.display = "block";
    }
</script>

</body>
</html>
