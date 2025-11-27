<?php
$dataFile = 'students.json';
$students = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

// SAVE FORM
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student = [
        'name' => $_POST['name'],
        'trade' => $_POST['trade'],
        'level' => $_POST['level'],
        'permission' => $_POST['permission'],
        'reason' => $_POST['reason'],
        'mistakes' => (int)$_POST['mistakes'],
        'time' => date('Y-m-d H:i:s')
    ];

    if ($student['mistakes'] >= 3) {
        die("<h2 style='color:red;text-align:center;margin-top:50px;'>❌ Uyu munyeshuri ntiyemerewe gusaba uruhushya (amakosa menshi).</h2>");
    }

    $students[] = $student;
    file_put_contents($dataFile, json_encode($students, JSON_PRETTY_PRINT), LOCK_EX);
    header("Location: records.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="rw">
<head>
<meta charset="UTF-8">
<title>ETEFOP Permission Form</title>

<style>
body {
  font-family: 'Segoe UI', sans-serif;
  background: #eef3f8;
  margin: 0;
  padding: 0;
}
.header {
  background: #0b63b7;
  color: white;
  text-align: center;
  padding: 20px;
  position: relative;
}
.header img {
  width: 70px;
  position: absolute;
  top: 10px;
  left: 20px;
}
.container {
  max-width: 600px;
  background: white;
  margin: 30px auto;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
h2 {text-align:center;color:#0b63b7;}
label {display:block;margin-top:10px;font-weight:bold;}
input, select, textarea {
  width: 100%;
  padding: 8px;
  margin-top:5px;
  border-radius: 6px;
  border: 1px solid #bbb;
}
button {
  background: #0b63b7;
  color: white;
  border: none;
  border-radius: 6px;
  padding: 10px 15px;
  cursor: pointer;
  margin-top: 15px;
  width: 100%;
}
button:hover {background:#084a84;}
.alert {
  background:#f8d7da;
  color:#842029;
  padding:8px;
  border-radius:8px;
  margin-top:10px;
  display:none;
}
.allowed {
  background:#d1e7dd;
  color:#0f5132;
}

/* --- CHECK BUTTON DESIGN --- */
.animated-check-btn {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #ff9800, #ff5722);
    border: none;
    color: white;
    font-size: 17px;
    font-weight: bold;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    margin-bottom: 15px;
}

.animated-check-btn:hover {
    background: linear-gradient(135deg, #ff5722, #e64a19);
    transform: translateY(-2px);
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.03); }
    100% { transform: scale(1); }
}
</style>
</head>

<body>

<div class="header">
  <img src="https://etefopruhengeri.ac.rw/images/icons/logo.png">
  <h2>ETEFOP TSS Ruhengeri</h2>
  <p>📝 Student Permission Services</p>
</div>

<div class="container">

<h2>Permission Request Form</h2>

<form method="POST" oninput="checkMistakeCount()">

    <!-- NEW ANIMATED BUTTON -->
    <button type="button" id="mistakeCheckBtn" onclick="checkBeforeWriting()" class="animated-check-btn">
        🔍 Check Mistakes
    </button>

    <label>Student's Name:</label>
    <input type="text" name="name" required>

    <label>Trade:</label>
    <input type="text" name="trade" required>

    <label>Level:</label>
    <select name="level" required>
      <option value="">--Hitamo Level--</option>
      <option value="Level 3">Level 3</option>
      <option value="Level 4">Level 4</option>
      <option value="Level 5">Level 5</option>
    </select>

    <label>Permission Type:</label>
    <select name="permission" id="perm" required>
      <option value="">--Hitamo permission--</option>
      <option value="Visit Family">Visit Family</option>
      <option value="Medical Leave">Medical Leave</option>
      <option value="Official Duty">Official Duty</option>
      <option value="Personal Issue">Personal Issue</option>
      <option value="Weekend Leave">Weekend Leave</option>
    </select>

    <label>Reason:</label>
    <textarea name="reason" id="reasonBox" rows="3" required></textarea>

    <label>[Mistakes] Amakosa y’umunyeshuri:</label>
    <input type="number" name="mistakes" id="mistakeCount" value="0" min="0" required>

    <div id="alertBox" class="alert"></div>

    <button type="submit" id="submitBtn">💾 Bika Amakuru</button>

</form>

<a href="records.php" class="link">📋 Reba urutonde rw’abasabye</a>

</div>

<script>
// AUTO CHECK REAL-TIME
function checkMistakeCount() {
  const count = parseInt(document.getElementById('mistakeCount').value);
  const alertBox = document.getElementById('alertBox');
  const perm = document.getElementById('perm');
  const reason = document.getElementById('reasonBox');
  const submitBtn = document.getElementById('submitBtn');

  alertBox.style.display = 'none';
  alertBox.classList.remove('allowed');
  perm.disabled = false;
  reason.disabled = false;
  submitBtn.disabled = false;

  if (count >= 3) {
    alertBox.innerText = "❌ Uyu munyeshuri ntiyemerewe gusaba uruhushya.";
    alertBox.style.display = 'block';
    perm.disabled = true;
    reason.disabled = true;
    submitBtn.disabled = true;
  } 
  else if (count > 0) {
    alertBox.innerText = "⚠️ Afite amakosa make ariko aracyemerewe gusaba uruhushya.";
    alertBox.style.display = 'block';
    alertBox.classList.add('allowed');
  }
  else {
    alertBox.innerText = "ℹ️ Nta kosa afite. Yemerewe gusaba uruhushya.";
    alertBox.style.display = 'block';
    alertBox.classList.add('allowed');
  }
}

// CHECK BUTTON (ANIMATED)
function checkBeforeWriting() {
    const count = parseInt(document.getElementById('mistakeCount').value);
    const btn = document.getElementById('mistakeCheckBtn');

    btn.style.animation = "pulse 0.4s ease";
    setTimeout(() => { btn.style.animation = ""; }, 400);

    if (isNaN(count)) {
        btn.innerHTML = "⚠️ Shyiramo amakosa mbere!";
        btn.style.background = "linear-gradient(135deg, #ff0000, #b71c1c)";
        return;
    }

    if (count >= 3) {
        btn.innerHTML = "❌ Too Many Mistakes!";
        btn.style.background = "linear-gradient(135deg, #d32f2f, #b71c1c)";
    }
    else if (count > 0) {
        btn.innerHTML = "⚠️ Few Mistakes - Allowed";
        btn.style.background = "linear-gradient(135deg, #ffa000, #f57c00)";
    }
    else {
        btn.innerHTML = "✅ No Mistakes - Allowed";
        btn.style.background = "linear-gradient(135deg, #4caf50, #2e7d32)";
    }
}
</script>

</body>
</html>





