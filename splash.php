<?php
session_start();

// Reba niba user yarinjiye
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    // Reba niba igihe kirenze iminota 5 (300 sec)
    if (time() - $_SESSION['login_time'] > 300) {
        session_destroy();
        header("Location: splash.php");
        exit;
    } else {
        header("Location: FORM.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="rw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ETEFOP TSS - Splash Login</title>
<style>
body {
  margin:0;
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background:#0b63b7;
  font-family:"Segoe UI",sans-serif;
  overflow:hidden;
}
.logo-circle {
  width:180px;
  height:180px;
  border-radius:50%;
  background:white;
  display:flex;
  justify-content:center;
  align-items:center;
  animation:spin 3s linear infinite;
  box-shadow:0 0 25px rgba(255,255,255,0.4);
}
@keyframes spin {
  from {transform:rotate(0deg);}
  to {transform:rotate(360deg);}
}
.logo-circle img {
  width:100px;
  height:100px;
  border-radius:50%;
}
.fade-out {
  animation:fadeout 1s forwards;
}
@keyframes fadeout {
  to {opacity:0; visibility:hidden;}
}
#login-box {
  display:none;
  flex-direction:column;
  align-items:center;
  background:white;
  padding:30px;
  border-radius:10px;
  box-shadow:0 4px 20px rgba(0,0,0,0.2);
}
#login-box input {
  padding:10px;
  width:220px;
  border:1px solid #ccc;
  border-radius:6px;
  margin-bottom:10px;
  font-size:1rem;
}
#login-box button {
  background:#0b63b7;
  color:white;
  border:none;
  padding:10px 20px;
  border-radius:6px;
  cursor:pointer;
}
#login-box button:hover {
  background:#084a84;
}
</style>
</head>
<body>
<div class="logo-circle" id="logo">
  <img src="https://etefopruhengeri.ac.rw/images/icons/logo.png" alt="ETEFOP Logo">
</div>

<div id="login-box">
  <img src="https://etefopruhengeri.ac.rw/images/icons/logo.png" width="80"><br>
  <h2>ETEFOP TSS Ruhengeri</h2>
  <p>Injiza ijambo ry’ibanga kugira ngo ukomeze:</p>
  <input type="password" id="pwd" placeholder="Enter password...">
  <button onclick="checkPassword()">Login</button>
  <p id="msg" style="color:red;"></p>
</div>

<script>
setTimeout(()=>{
  document.getElementById("logo").classList.add("fade-out");
  setTimeout(()=>{
    document.getElementById("logo").style.display="none";
    document.getElementById("login-box").style.display="flex";
  }, 1000);
}, 3000);

function checkPassword(){
  const pwd = document.getElementById("pwd").value.trim();
  if(pwd === "ETEFOP2025"){
    // twohereza kuri server ifate session
    fetch("start_session.php").then(()=>window.location.href="IGO.php");
  } else {
    document.getElementById("msg").innerText="❌ Password siyo. Ongera ugerageze.";
  }
}
</script>
</body>
</html>
