<?php
$dataFile = 'data.json';
if (!file_exists($dataFile)) file_put_contents($dataFile, '[]');
$records = json_decode(file_get_contents($dataFile), true) ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $trade = trim($_POST['trade']);
    $level = trim($_POST['level']);
    $mistake = trim($_POST['mistake']);
    $time = date('Y-m-d H:i:s');

    $new = [
        'name' => $name,
        'trade' => $trade,
        'level' => $level,
        'mistake' => $mistake,
        'time' => $time
    ];
    $records[] = $new;
    file_put_contents($dataFile, json_encode($records, JSON_PRETTY_PRINT));

    header("Location: list.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="rw">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ETEFOP TSS - Kwandika amakosa</title>
<style>
:root{--primary:#0b63b7;--accent:#198754;}
*{box-sizing:border-box}
body{margin:0;font-family:Segoe UI,Arial,sans-serif;background:#f4f7fc;color:#222;}
.header{
  background:linear-gradient(90deg,var(--primary),#0760a6);
  color:#fff;padding:14px 20px;display:flex;align-items:center;gap:16px;
  box-shadow:0 3px 8px rgba(0,0,0,0.08);
}
.header img{height:64px;width:64px;border-radius:8px;object-fit:cover;border:2px solid rgba(255,255,255,0.15);}
.header .title{font-size:1.25rem;font-weight:700;}
.container{max-width:760px;margin:28px auto;background:#fff;padding:22px;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,0.06);}
h1{margin:0 0 12px 0;color:var(--primary);text-align:center;}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.form-grid input,.form-grid select,textarea{width:100%;padding:10px;border-radius:8px;border:1px solid #cfd8e3;font-size:1rem;}
textarea{grid-column:1 / -1;min-height:90px;resize:vertical;}
.actions{display:flex;gap:10px;margin-top:12px;justify-content:space-between;align-items:center;}
.btn{background:var(--primary);color:#fff;padding:10px 14px;border:none;border-radius:8px;cursor:pointer;font-weight:600;}
.btn.secondary{background:var(--accent);text-decoration:none;display:inline-block;padding:10px 14px;color:#fff;border-radius:8px;}
.link{font-size:0.95rem;}
.footer-note{margin-top:14px;font-size:0.9rem;color:#555;}
@media(max-width:700px){
  .form-grid{grid-template-columns:1fr;}
  .header{padding:12px}
  .header img{height:56px;width:56px}
}
</style>
</head>
<body>

<!-- Header with logo -->
<div class="header">
  <!-- Replace src with your own logo URL or local path like "logo.png" -->
  <img src="etefop.png" alt="ETEFOP Logo">
  <div>
    <div class="title">ETEFOP TSS Ruhengeri</div>
    <div style="font-size:0.9rem;opacity:0.95;">Kwandika amakosa y'abanyeshuri</div>
  </div>
</div>

<div class="container">
  <h1>📋 ETEFOP Student's BEHAVIOUR</h1>

  <form method="post" novalidate>
    <div class="form-grid">
      <input type="text" name="name" placeholder="Amazina y'umunyeshuri (ex: Nshimiyimana Eric)" required>
      <input type="text" name="trade" placeholder="Trade (ex: Electricity)" required>
      <input type="text" name="level" placeholder="Level (ex: L5 / L6)" required>
      <input type="text" name="phone" placeholder="Telephone (optional, ex: 078...)">
      <textarea name="mistake" placeholder="Sobanura ikosa ryakozwe..." required></textarea>
    </div>

    <div class="actions">
      <button type="submit" class="btn">Bika Ikosa</button>
      <div class="link">
        <a class="btn secondary" href="list.php" style="text-decoration:none;">Reba Urutonde rw'abanyeshuri</a>
      </div>
    </div>

    <div class="footer-note">
      Igihe: <?= date('Y-m-d H:i:s') ?> — Amakuru abikwa muri <code>data.json</code> (nta database).
    </div>
  </form>
</div>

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
<button type="button" id="mistakeCheckBtn" onclick="checkBeforeWriting()" class="animated-check-btn">
    🔍 Check Mistakes
</button>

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
