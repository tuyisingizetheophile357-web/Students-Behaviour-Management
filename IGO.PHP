<!DOCTYPE html>
<html lang="rw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ETEFOP Welcome Gate</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body,html{
  height:100%;width:100%;
  font-family:'Segoe UI',sans-serif;
  background:#000;overflow:hidden;
}

/* Background image */
.background{
  position:absolute;inset:0;
  background:url("ifoto.png") center/cover no-repeat;
  filter:brightness(0.5);
  z-index:0;
}

/* Door styles */
.door{
  position:absolute;top:0;width:50%;height:100%;
  background:linear-gradient(180deg,#0b63b7,#032647);
  transition:transform 1.5s ease-in-out;
  display:flex;align-items:center;justify-content:center;
  z-index:2;box-shadow:inset 0 0 40px rgba(0,0,0,0.5);
}
.left{left:0;transform-origin:left center;}
.right{right:0;transform-origin:right center;}

.handle{
  width:90px;height:90px;
  background:rgba(255,255,255,0.1);
  border:2px solid rgba(255,255,255,0.3);
  border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  color:white;font-size:28px;cursor:grab;
  user-select:none;transition:0.3s;
}
.handle:hover{background:rgba(255,255,255,0.3);}

/* Login box */
.login{
  position:absolute;
  top:50%;left:50%;
  transform:translate(-50%,-50%);
  background:rgba(255,255,255,0.1);
  border-radius:12px;
  backdrop-filter:blur(8px);
  padding:25px;width:320px;
  display:none;text-align:center;
  color:white;z-index:5;
}
.login input{
  width:100%;padding:10px;margin:8px 0;
  border:none;border-radius:8px;
  background:rgba(255,255,255,0.2);
  color:white;outline:none;
}
.login button{
  width:100%;padding:10px;
  background:#0b63b7;border:none;
  border-radius:10px;color:white;
  font-weight:bold;cursor:pointer;
}
.login button:hover{background:#084a84;}
.message{margin-top:10px;font-size:14px;color:#ff8080;}

.welcome-text{
  position:absolute;top:20%;width:100%;
  text-align:center;font-size:2em;
  color:white;z-index:3;
  opacity:0;transition:opacity 1s ease;
}
.show{opacity:1;}
</style>
</head>
<body>

<div class="background"></div>
i
<div class="door left" id="leftDoor"><div class="handle" id="leftHandle">🔑</div></div>
<div class="door right" id="rightDoor"><div class="handle" id="rightHandle">🚪</div></div>

<div class="welcome-text" id="welcomeText">Murakaza neza muri ETEFOP TSS RUHENGERI</div>

<div class="login" id="loginBox">
  <h2>Injira muri System</h2>
  <input type="password" id="password" placeholder="Shyiramo password">
  <button onclick="checkPassword()"><a href="form.php">Injira</a></button>
  <div class="message" id="message"></div>
  <button style="margin-top:15px;background:#b70b0b" onclick="closeDoors()">🔒 Funga Inzugi</button>

</div>

<audio id="welcomeSound" src="recor.mp3"></audio>

<script>
const leftDoor=document.getElementById('leftDoor');
const rightDoor=document.getElementById('rightDoor');
const leftHandle=document.getElementById('leftHandle');
const rightHandle=document.getElementById('rightHandle');
const loginBox=document.getElementById('loginBox');
const welcomeText=document.getElementById('welcomeText');
const sound=document.getElementById('welcomeSound');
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
    if(delta>120){
      if(side==="left"){leftDoor.style.transform="translateX(-100%)";leftOpened=true;}
      if(side==="right"){rightDoor.style.transform="translateX(100%)";rightOpened=true;}
      if(leftOpened&&rightOpened){
        showLogin();
        playSound();
      }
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
  welcomeText.classList.add("show");
}
function playSound(){
  sound.play();
}
function closeDoors(){
  leftDoor.style.transform="translateX(0)";
  rightDoor.style.transform="translateX(0)";
  leftOpened=false;rightOpened=false;
  loginBox.style.display="none";
  welcomeText.classList.remove("show");
}

/* Password validation */
function checkPassword(){
  const correct="ETEFOP2025"; // Hindura hano password
  const input=document.getElementById("password").value;
  const msg=document.getElementById("message");
  if(input===correct){
    msg.style.color="#00ff99";
    msg.textContent="Murakaza neza!";
    setTimeout(()=>{alert("Welcome to ETEFOP System 🎓");},1000);
  }else{
    msg.style.color="#ff8080";
    msg.textContent="Password siyo! Ongera ugerageze.";
  }
}
</script>
</body>
</html>
