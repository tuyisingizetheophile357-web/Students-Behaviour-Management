<?php
session_start();
if (empty($_SESSION['etefop_logged_in'])) {
    header('Location: splash.php');
    exit;
}

$dataFile = 'students.json';
$students = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $students[] = [
        'name' => $_POST['name'],
        'trade' => $_POST['trade'],
        'level' => $_POST['level'],
        'permission' => $_POST['permission'],
        'reason' => $_POST['reason'],
        'mistakes' => (int)$_POST['mistakes'],
        'time' => date('Y-m-d H:i:s')
    ];
    file_put_contents($dataFile, json_encode($students, JSON_PRETTY_PRINT));
    header('Location: records.php');
    exit;
}
?>
<!doctype html>
<html lang="rw">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>ETEFOP - Form</title>
<style>
body{font-family:Segoe UI,Arial;background:#f1f6fb;margin:0}
.header{background:#0b63b7;color:#fff;padding:12px 18px;display:flex;align-items:center;gap:12px}
.header img{height:56px;border-radius:8px}
.container{max-width:720px;margin:28px auto;background:#fff;padding:20px;border-radius:10px;box-shadow:0 6px 20px rgba(0,0,0,0.06)}
label{display:block;margin-top:10px;font-weight:600}
input,select,textarea{width:100%;padding:10px;border-radius:8px;border:1px solid #d6e6f5;margin-top:6px}
button{margin-top:14px;padding:10px 14px;border-radius:8px;background:#0b63b7;color:#fff;border:none;cursor:pointer}
.top-actions{display:flex;gap:10px;justify-content:flex-end;margin-bottom:8px}
a.btn{background:#198754;color:#fff;padding:8px 10px;border-radius:8px;text-decoration:none}
</style>
</head>
<body>
  <div class="header">
    <img src="https://etefopruhengeri.ac.rw/images/icons/logo.png" alt="logo">
    <div><strong>ETEFOP TSS Ruhengeri</strong><div style="font-size:0.9rem">Form yo kwandika</div></div>
    <div style="margin-left:auto"><a class="btn" href="records.php">Reba records</a> <a class="btn" href="logout.php">Sohoka</a></div>
  </div>

  <div class="container">
    <h2>Injiza Amakuru y'umunyeshuri</h2>
    <form method="post">
      <label>Amazina</label><input name="name" required>
      <label>Trade</label><input name="trade" required>
      <label>Level</label>
      <select name="level" required>
        <option value="">--Hitamo--</option>
        <option>L3</option><option>L4</option><option>L5</option>
      </select>

      <label>Permission</label>
      <select name="permission" required>
        <option value="">--Hitamo--</option>
        <option>Visit Family</option><option>Medical Leave</option><option>Official Duty</option>
        <option>Personal Issue</option><option>Weekend Leave</option><option>Shopping</option>
      </select>

      <label>Impamvu</label><textarea name="reason" rows="3" required></textarea>

      <label>Umubare w'amakosa</label><input type="number" name="mistakes" min="0" max="10" value="0" required>

      <button type="submit">💾 Bika Amakuru</button>
    </form>
  </div>
</body>
</html>
