<!DOCTYPE html>
<html lang="rw">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ETEFOP Welcome Gate</title>
<style>
body,html{
  margin:0;padding:0;overflow:hidden;
  height:100%;width:100%;
  background:#000;font-family:sans-serif;
}
.container{
  position:relative;
  width:100%;height:100vh;
  overflow:hidden;
}
.background{
  position:absolute;inset:0;
  background:url("https://www.dioceseruhengeri.org/public/images/Kwiga%20muri%20ETEFOP%20TSS_03_25_img8.jpg");
  background-size:cover;
  background-position:center;
  filter:brightness(0.6);
  z-index:0;
}
.door{
  position:absolute;top:0;width:50%;height:100%;
  background:#062c4f;
  display:flex;align-items:center;justify-content:center;
  transition:transform 1s ease-in-out;
  box-shadow:inset 0 0 50px rgba(0,0,0,0.5);
}
.left{left:0;transform-origin:left center;}
.right{right:0;transform-origin:right center;}

.handle{
  width:80px;height:80px;background:rgba(255,255,255,0.1);
  border:2px solid rgba(255,255,255,0.3);
  border-radius:50%;cursor:grab;display:flex;
  align-items:center;justify-content:center;
  color:white;font-size:22px;user-select:none;
}
.login{
  position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);
  background:rgba(255,255,255,0.1);padding:25px;border-radius:10px;
  backdrop-filter:blur(8px);width:300px;display:none;
}
.login input{width:100%;padding:10px;margin:5px 0;border:none;border-radius:5px;}
.login button{width:100%;padding:10px;background:#0b63b7;border:none;color:#fff;font-weight:bold;border-radius:5px;cursor:pointer;}
.login h2{text-align:center;color:white;}
.message{text-align:center;color:#fff;margin-top:10px;}
</style>
</head>
<body>
<div class="container" id="scene">
  <div class="background"></div>
  <div class="door left" id="leftDoor"><div class="handle" id="leftHandle">🔑</div></div>
  <div class="door right" id="rightDoor"><div class="handle" id="rightHandle">🚪</div></div>

  <div class="login" id="loginBox">
    <h2>Injira muri ETEFOP</h2>
    <input type="password" id="pass" placeholder="Shyiramo password">
    <button onclick="checkPassword()">Injira</button>
    <div class="message" id="msg"></div>
  </div>
</div>

<script>
const leftHandle=document.getElementById("leftHandle");
const rightHandle=document.getElementById("rightHandle");
const leftDoor=document.getElementById("leftDoor");
const rightDoor=document.getElementById("rightDoor");
const loginBox=document.getElementById("loginBox");
let leftOpened=false,rightOpened=false;

function dragHandle(handle,side){
  let startX;
  handle.addEventListener("mousedown",start);
  handle.addEventListener("touchstart",start);
  
  function start(e){
    startX=e.clientX||(e.touches&&e.touches[0].clientX);
    document.addEventListener("mousemove",move);
    document.addEventListener("touchmove",move);
    document.addEventListener("mouseup",end);
    document.addEventListener("touchend",end);
  }
  function move(e){
    let x=e.clientX||(e.touches&&e.touches[0].clientX);
    let delta=Math.abs(x-startX);
    if(delta>150){ // threshold
      if(side==="left"){leftDoor.style.transform="translateX(-100%)";leftOpened=true;}
      if(side==="right"){rightDoor.style.transform="translateX(100%)";rightOpened=true;}
      if(leftOpened&&rightOpened){showLogin();}
      end();
    }
  }
  function end(){
    document.removeEventListener("mousemove",move);
    document.removeEventListener("touchmove",move);
  }
}
dragHandle(leftHandle,"left");
dragHandle(rightHandle,"right");

function showLogin(){
  loginBox.style.display="block";
}

function checkPassword(){
  const correct="ETEFOP2025"; // hindura hano password
  const input=document.getElementById("pass").value;
  const msg=document.getElementById("msg");
  if(input===correct){
    msg.style.color="#00ff99";
    msg.textContent="Murakaza neza!";
    setTimeout(()=>{window.location.href="form.html";},1200);
  }else{
    msg.style.color="#ff8080";
    msg.textContent="Password siyo!";
  }
}
</script>
</body>
</html>
