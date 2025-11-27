



<?php
$dataFile = 'students.json';
$students = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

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
    $students[] = $student;
    file_put_contents($dataFile, json_encode($students, JSON_PRETTY_PRINT));
    header("Location: records.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="rw">
<head>
<meta charset="UTF-8">
<title>ETEFOP - Kwiyandikisha</title>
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
  position: absolute;
  top: 10px;
  left: 20px;
  width: 70px;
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
.link {
  display:block;
  text-align:center;
  margin-top:10px;
}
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
</style>
</head>
<body>
<div class="header">
  <img src="etefop.png" alt="Logo">
  <h2>ETEFOP TSS Ruhengeri</h2>
  <p>📝 Form yo Kwiyandikisha no Gusaba Uruhushya</p>
</div>

<div class="container">
  <h2>Student's Permission Services</h2>
  <a href="list.php"><h3>Check the List Of Student's Behaviour before writting Student's Permission</h3></a>
  <form method="POST" oninput="checkMistakeCount()">
    <label>Student's Name:</label>
    <input type="text" name="name" id="studentName" required>

    <label>Trade:</label>
    <input type="text" name="trade" required>

    <label>Level:</label>
    <select name="level" required>
      <option value="">--Hitamo Level--</option>
      <option value="Level 3">Level 3</option>
      <option value="Level 4">Level 4</option>
      <option value="Level 5">Level 5</option>
    </select>

    <label>Permission (hitamo imwe muri nyinshi):</label>
    <select name="permission" id="perm" required>
      <option value="">--Hitamo permission--</option>
      <option value="Visit Family">Visit Family</option>
      <option value="Medical Leave">Medical Leave</option>
      <option value="Official Duty">Official Duty</option>
      <option value="Personal Issue">Personal Issue</option>
      <option value="Weekend Leave">Weekend Leave</option>
    </select>

    <label>Reasons:</label>
    <textarea name="reason" id="reasonBox" rows="3" required></textarea>

    <label>[Mistakes] Umubare w’amakosa afite:</label>
    <input type="number" id="mistakeCount" name="mistakes" min="0" value="0" required>

    <div id="alertBox" class="alert"></div>

    <button type="submit" id="submitBtn">💾 Bika Amakuru</button>

  <a href="records.php" class="link">📋 Reba urutonde rw’abasabye</a>
</div>

<script>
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
    alertBox.innerText = "❌ Bitewe n’amakosa menshi (≥3), uyu munyeshuri ntiyemerewe gusaba uruhushya.";
    alertBox.style.display = 'block';
    perm.disabled = true;
    reason.disabled = true;
    submitBtn.disabled = true;
  } else if (count > 0) {
    alertBox.innerText = "✅ Uyu munyeshuri afite amakosa make ariko yemerewe gusaba uruhushya.";
    alertBox.classList.add('allowed');
    alertBox.style.display = 'block';
  } else {
    alertBox.innerText = "ℹ️ Nta kosa afite. Yemerewe gusaba uruhushya.";
    alertBox.classList.add('allowed');
    alertBox.style.display = 'block';
  }
}
</script>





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









</body>
</html>




<?php
$dataFile = 'students.json';
$students = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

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
        die("<h2 style='color:red;text-align:center'>Uyu munyeshuri ntiyemerewe gusaba uruhushya (amakosa menshi).</h2>");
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
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ETEFOP Permission Form</title>
<style>
body {
  font-family: 'Segoe UI', sans-serif;
  background: linear-gradient(135deg, #0b63b7, #1b9ce2);
  margin: 0;
  padding: 0;
  color: #333;
}
.header {
  background: rgba(255,255,255,0.1);
  color: white;
  text-align: center;
  padding: 30px;
}
.header img {
  width: 70px;
}
.container {
  max-width: 650px;
  background: white;
  margin: 40px auto;
  padding: 30px;
  border-radius: 15px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.2);
  animation: slideUp 0.7s ease;
}
@keyframes slideUp {
  from {opacity:0; transform:translateY(40px);}
  to {opacity:1; transform:translateY(0);}
}
label {display:block;margin-top:10px;font-weight:bold;}
input, select, textarea {
  width: 100%;
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #bbb;
  margin-top:5px;
  font-size: 15px;
}
button {
  background: #0b63b7;
  color: white;
  border: none;
  border-radius: 8px;
  padding: 12px;
  cursor: pointer;
  font-size: 16px;
  width: 100%;
  margin-top: 15px;
  transition: 0.3s;
}
button:hover {background:#084a84;}
.alert {
  display:none;
  padding:10px;
  margin-top:10px;
  border-radius:8px;
}
