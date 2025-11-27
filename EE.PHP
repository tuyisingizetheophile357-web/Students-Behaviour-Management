<!DOCTYPE html>
<html lang="rw">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>ETEFOP — Welcome (Drag-to-open doors)</title>
<style>
  :root{
    --accent:#0b63b7;
    --dark:#083e6a;
    --bg:#041022;
  }
  *{box-sizing:border-box;margin:0;padding:0}
  html,body{height:100%;font-family:Segoe UI,Roboto,system-ui;background:var(--bg);color:#fff}
  .stage{position:relative;width:100%;height:100vh;overflow:hidden;display:flex;align-items:center;justify-content:center}
  /* background image */
  .bg{
    position:absolute;inset:0;background-image:url("https://www.dioceseruhengeri.org/public/images/Kwiga%20muri%20ETEFOP%20TSS_03_25_img8.jpg");
    background-size:cover;background-position:center;filter:brightness(0.5) contrast(1.05);transform:scale(1.03);z-index:0;
  }

  /* Doors */
  .door {
    position:absolute;
    top:0;
    height:100%;
    width:50%;
    z-index:2;
    display:flex;
    align-items:center;
    justify-content:center;
    transform-origin: center;
    transition: transform 1s cubic-bezier(.2,.9,.3,1), box-shadow .3s;
    box-shadow: inset 0 0 60px rgba(0,0,0,0.35);
  }
  .door.left { left:0; transform-origin:left center; background: linear-gradient(180deg,#05283f,#083e6a); }
  .door.right{ right:0; transform-origin:right center; background: linear-gradient(180deg,#05283f,#0b63b7); }

  /* Wooden detail */
  .door::after{
    content:"";
    position:absolute;inset:0;
    background:
      linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px),
      linear-gradient(180deg, rgba(255,255,255,0.02) 1px, transparent 1px);
    background-size: 40px 40px, 1px 40px;
    opacity:0.12;
    pointer-events:none;
  }

  /* handle/pull tab */
  .handle {
    position:relative;
    width:120px;
    height:60px;
    border-radius:10px;
    background:linear-gradient(180deg, rgba(255,255,255,0.06), rgba(255,255,255,0.02));
    border:1px solid rgba(255,255,255,0.08);
    display:flex;
    align-items:center;
    justify-content:center;
    cursor:grab;
    user-select:none;
    touch-action:none;
    z-index:3;
    box-shadow: 0 8px 18px rgba(2,8,20,0.5);
  }
  .handle:active{ cursor:grabbing }
  .handle .icon{ font-size:22px; margin-right:8px }

  .handle .text { font-weight:700; letter-spacing:0.3px; font-size:13px; color:#eef6ff }

  /* overlay hint */
  .hint {
    position:absolute;top:14px;left:50%;transform:translateX(-50%);
    background:rgba(0,0,0,0.35);padding:8px 12px;border-radius:20px;font-size:13px;color:#dbeeff;z-index:4
  }

  /* progress bar under each handle */
  .progress {
    position:absolute;bottom:20px;left:50%;transform:translateX(-50%);width:70%;height:6px;background:rgba(255,255,255,0.06);border-radius:12px;overflow:hidden;opacity:.8;
    z-index:2;
  }
  .progress .bar { height:100%; width:0%; background:linear-gradient(90deg,var(--accent),var(--dark)); transition:width .12s linear }

  /* login box (hidden until doors open) */
  .login {
    position:relative;
    z-index:5;
    width:380px;
    max-width:92%;
    padding:18px;
    border-radius:12px;
    background: linear-gradient(180deg, rgba(255,255,255,0.06), rgba(255,255,255,0.03));
    box-shadow: 0 12px 40px rgba(0,0,0,0.5);
    backdrop-filter: blur(6px);
    opacity:0;
    transform:translateY(12px);
    transition:opacity .5s ease, transform .5s ease;
    text-align:left;
  }
  .login.show{ opacity:1; transform:translateY(0) }

  .login h3{ margin:0 0 8px 0; color:#fff }
  .login p{ margin:0 0 14px 0; color:#dbeeff; font-size:13px }

  .login label{ display:block; font-size:13px; color:#e9f3ff; margin-top:8px; font-weight:600 }
  .login input{ width:100%; padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.07); background:rgba(255,255,255,0.02); color:#fff; margin-top:6px; outline:none }

  .btn { margin-top:12px; width:100%; padding:10px;border-radius:10px;border:none;background:linear-gradient(90deg,var(--accent),var(--dark)); color:#fff; font-weight:700; cursor:pointer }

  .small { margin-top:10px; font-size:13px; color:#dbeeff; text-align:center }

  /* when opened: animate doors */
  .opened .door.left { transform: rotateY(-85deg) translateX(-8%); opacity:0.98; box-shadow:none }
  .opened .door.right{ transform: rotateY(85deg) translateX(8%); opacity:0.98; box-shadow:none }
  .opened .bg{ filter:brightness(0.9) contrast(1) }
  .opened .login { opacity:1; transform:translateY(0); transition-delay:.6s }

  /* small screens */
  @media (max-width:700px){
    .handle{ width:100px; height:52px; font-size:13px }
    .progress{ width:86% }
    .login{ width:92% }
  }
</style>
</head>
<body>
  <div class="stage" id="stage">
    <div class="bg" aria-hidden="true"></div>

    <div class="door left" id="doorLeft">
      <!-- handle sits slightly inside door -->
      <div class="handle" id="handleLeft" role="button" aria-label="Gukurura ibisate by'ibumoso">
        <span class="icon">🔑</span><span class="text">Kurura</span>
      </div>

      <div style="position:absolute;bottom:18px;left:50%;transform:translateX(-50%);width:100%;max-width:420px;">
        <div class="progress"><div class="bar" id="barLeft"></div></div>
      </div>
    </div>

    <div class="door right" id="doorRight">
      <div class="handle" id="handleRight" role="button" aria-label="Gukurura ibisate by'iburyo">
        <span class="icon">🚪</span><span class="text">Kurura</span>
      </div>

      <div style="position:absolute;bottom:18px;left:50%;transform:translateX(-50%);width:100%;max-width:420px;">
        <div class="progress"><div class="bar" id="barRight"></div></div>
      </div>
    </div>

    <div class="hint" id="hint">Kurura impande zombi kugirango inzugi zifunguke</div>

    <div class="login" id="loginCard" aria-hidden="true" role="dialog" aria-labelledby="loginTitle">
      <h3 id="loginTitle">Injira — ETEFOP Permission</h3>
      <p>Andika password (password ibikwa muri code)</p>

      <label for="pw">Password</label>
      <input id="pw" type="password" placeholder="Shyiramo ijambo ry'ibanga">

      <button class="btn" id="submitBtn">Injira</button>
      <div class="small" id="statusText" aria-live="polite"></div>
    </div>
  </div>

<script>
/*
  Drag-to-open doors with two handles.
  - User must drag each handle horizontally toward the center.
  - When both reach threshold, doors animate open and login shows.
  - Password is stored in JS variable `correctPassword` (change as needed).
  - on success -> call onSuccess() (currently alerts and could redirect to form.php)
*/

(function(){
  // === CONFIG ===
  const openThresholdPercent = 42; // how far each handle must be dragged (percent of door width)
  const correctPassword = "ETEFOP2025"; // <<< CHANGE THIS PASSWORD HERE

  // elements
  const stage = document.getElementById('stage');
  const doorLeft = document.getElementById('doorLeft');
  const doorRight = document.getElementById('doorRight');
  const handleLeft = document.getElementById('handleLeft');
  const handleRight = document.getElementById('handleRight');
  const barLeft = document.getElementById('barLeft');
  const barRight = document.getElementById('barRight');
  const hint = document.getElementById('hint');
  const loginCard = document.getElementById('loginCard');
  const pwInput = document.getElementById('pw');
  const submitBtn = document.getElementById('submitBtn');
  const statusText = document.getElementById('statusText');

  // state
  let leftProgress = 0;   // 0..100
  let rightProgress = 0;
  let dragging = null; // 'left' or 'right' or null
  let startX = 0;
  let doorWidth = stage.clientWidth / 2;

  // helper: clamp
  const clamp = (v, a, b) => Math.max(a, Math.min(b, v));

  function updateVisuals() {
    barLeft.style.width = leftProgress + '%';
    barRight.style.width = rightProgress + '%';
  }

  function checkOpen() {
    if (leftProgress >= openThresholdPercent && rightProgress >= openThresholdPercent) {
      // open doors
      stage.classList.add('opened');
      loginCard.classList.add('show');
      loginCard.setAttribute('aria-hidden','false');
      hint.textContent = "Inzugi zafungutse. Injira ukoresheje password.";
    }
  }

  // pointer event handlers generalized
  function pointerDown(e, which) {
    e.preventDefault();
    dragging = which;
    startX = e.clientX || (e.touches && e.touches[0].clientX);
    // set capture for pointer events (if supported)
    if (e.target.setPointerCapture && e.pointerId) {
      try{ e.target.setPointerCapture(e.pointerId); }catch(err){}
    }
  }

  function pointerMove(e) {
    if (!dragging) return;
    const x = e.clientX || (e.touches && e.touches[0].clientX);
    const delta = x - startX;
    // compute percent relative to doorWidth
    if (dragging === 'left') {
      // left handle dragged RIGHT -> increase progress
      const pct = clamp( (delta / doorWidth) * 100, 0, 100 );
      leftProgress = Math.round(pct);
    } else if (dragging === 'right') {
      // right handle dragged LEFT -> decrease x so invert delta
      const pct = clamp( (-delta / doorWidth) * 100, 0, 100 );
      rightProgress = Math.round(pct);
    }
    updateVisuals();
    // small UI cue: when either progress reaches threshold, change hint
    if (leftProgress >= openThresholdPercent && rightProgress >= openThresholdPercent) {
      hint.textContent = "Kurangiza! Inzugi zirafunguka...";
      checkOpen();
    } else {
      hint.textContent = "Kurura impande zombi kugirango inzugi zifunguke";
    }
  }

  function pointerUp(e) {
    // if not opened, gently reset partial progress after short delay (gives forgiving UX)
    if (!(leftProgress >= openThresholdPercent && rightProgress >= openThresholdPercent)) {
      // animated reset
      const reset = setInterval(()=> {
        if (leftProgress > 0) leftProgress = Math.max(0, leftProgress - 6);
        if (rightProgress > 0) rightProgress = Math.max(0, rightProgress - 6);
        updateVisuals();
        if (leftProgress === 0 && rightProgress === 0) {
          clearInterval(reset);
        }
      }, 12);
    }
    dragging = null;
  }

  // attach mouse and touch events to handles
  ['mousedown','touchstart'].forEach(ev => {
    handleLeft.addEventListener(ev, function(e){ pointerDown(e, 'left'); }, {passive:false});
    handleRight.addEventListener(ev, function(e){ pointerDown(e, 'right'); }, {passive:false});
  });

  // pointermove on window for broader tracking
  ['mousemove','touchmove'].forEach(ev => {
    window.addEventListener(ev, function(e){ pointerMove(e); }, {passive:false});
  });

  ['mouseup','touchend','touchcancel'].forEach(ev => {
    window.addEventListener(ev, function(e){ pointerUp(e); }, {passive:true});
  });

  // also allow keyboard open (accessibility): press Enter to simulate open
  window.addEventListener('keydown', (e)=>{
    if (e.key === 'Enter' && !stage.classList.contains('opened')) {
      // quick open simulation
      leftProgress = rightProgress = openThresholdPercent;
      updateVisuals();
      checkOpen();
    }
  });

  // handle window resize (recompute doorWidth)
  window.addEventListener('resize', ()=> { doorWidth = stage.clientWidth / 2; });

  // submit password
  submitBtn.addEventListener('click', ()=> {
    const val = pwInput.value || '';
    statusText.textContent = '';
    if (!val.trim()) {
      statusText.textContent = "Andika password.";
      return;
    }
    if (val === correctPassword) {
      statusText.style.color = "#bff5c1";
      statusText.textContent = "Password niyo — Murakaza neza!";
      onSuccess();
    } else {
      statusText.style.color = "#ffb3b3";
      statusText.textContent = "Password siyo — Ongera ugerageze.";
    }
  });

  // simple success handler (change/redirect as needed)
  function onSuccess(){
    // default: redirect to `form.php` (if using PHP backend). Uncomment desired action.
    // window.location.href = "form.php";
    // or show a friendly modal. For demo, we'll wait shortly, then redirect to form.html
    setTimeout(()=> {
      alert("Murakaza neza — urajyanywe imbere.");
      // redirect (change path as you have)
      window.location.href = "form.html";
    }, 700);
  }

  // initial compute
  doorWidth = stage.clientWidth / 2;
  updateVisuals();

})();
</script>
</body>
</html>
