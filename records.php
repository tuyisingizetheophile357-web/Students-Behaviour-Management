
<?php
// records.php — version ifite Delete ikora neza kandi ifite password confirmation
define('ADMIN_PASSWORD', 'ETEFOP2025'); // Hindura password niba ushaka

$dataFile = 'students.json';
$students = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

// Permissions zemewe
$allowed_permissions = ["Visit Family", "Medical Leave", "Official Duty", "Personal Issue", "Weekend Leave"];

// ——— DELETE REQUEST ———
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_index'])) {
    $index = (int) $_POST['delete_index'];
    $password = $_POST['password'] ?? '';

    if ($password !== ADMIN_PASSWORD) {
        echo "<script>alert('❌ Password siyo! Gusiba byanze.');window.location='records.php';</script>";
        exit;
    }

    if (isset($students[$index])) {
        unset($students[$index]);
        $students = array_values($students);
        file_put_contents($dataFile, json_encode($students, JSON_PRETTY_PRINT));
        echo "<script>alert('✅ Record yasibwe neza.');window.location='records.php';</script>";
        exit;
    } else {
        echo "<script>alert('⚠️ Record ntiyabonetse.');window.location='records.php';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="rw">
<head>
<meta charset="UTF-8">
<title>ETEFOP - Urutonde rw’abasaba uruhushya</title>
<style>
body {font-family:'Segoe UI',sans-serif;background:#eef3f8;margin:0;}
.header {background:#0b63b7;color:white;text-align:center;padding:15px;position:relative;}
.header img {position:absolute;top:8px;left:20px;width:70px;}
.container {
  max-width:1000px;margin:30px auto;background:white;padding:20px;
  border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.1);
}
.search-box {margin-bottom:15px;text-align:right;}
.search-box input {
  padding:8px;border-radius:6px;border:1px solid #ccc;width:280px;
}
table {width:100%;border-collapse:collapse;}
th,td {padding:10px;border:1px solid #ccc;text-align:left;}
th {background:#0b63b7;color:white;}
tr:nth-child(even){background:#f9fbfd;}
.status {font-weight:bold;padding:5px 8px;border-radius:6px;}
.status.allowed {background:#d1e7dd;color:#0f5132;}
.status.denied {background:#f8d7da;color:#842029;}
.status.pending {background:#fff3cd;color:#856404;}
.btn {
  padding:6px 10px;border:none;border-radius:6px;cursor:pointer;font-weight:bold;
}
.btn-delete {background:#dc3545;color:white;}
.btn-delete:hover {background:#b02a37;}
</style>
</head>
<body>
<div class="header">
  <img src="etefop.png" alt="ETEFOP Logo">
  <h2>ETEFOP TSS RUHENGERI - URUTONDE RW’ABASABA URUHUSHYA</h2>
</div>

<div class="container">
  <div class="search-box">
    <input type="text" id="search" placeholder="🔍 Shaka umunyeshuri..." onkeyup="searchTable()">
  </div>

  <?php if (empty($students)): ?>
    <p>Nta musaba uruhushya kugeza ubu.</p>
  <?php else: ?>
  <table id="tbl">
    <tr>
      <th>#</th>
      <th>Izina</th>
      <th>Trade</th>
      <th>Level</th>
      <th>Permission</th>
      <th>Impamvu</th>
      <th>Amakosa</th>
      <th>Status</th>
      <th>Igihe</th>
      <th>Ibikorwa</th>
    </tr>
    <?php foreach ($students as $i => $s): 
        $status = 'pending';
        $message = '';
        if (!in_array($s['permission'], $allowed_permissions)) {
            $status = 'denied';
            $message = "Permission usabye ntiyemewe muri systeme.";
        } elseif ($s['mistakes'] >= 3) {
            $status = 'denied';
            $message = "❌ Bitewe n’amakosa 3, ntiwemerewe iyi service.";
        } else {
            $status = 'allowed';
            $message = "✅ Wemerewe kugenda.";
        }
    ?>
    <tr>
      <td><?= $i+1 ?></td>
      <td><?= htmlspecialchars($s['name']) ?></td>
      <td><?= htmlspecialchars($s['trade']) ?></td>
      <td><?= htmlspecialchars($s['level']) ?></td>
      <td><?= htmlspecialchars($s['permission']) ?></td>
      <td><?= htmlspecialchars($s['reason']) ?></td>
      <td><?= htmlspecialchars($s['mistakes']) ?></td>
      <td><span class="status <?= $status ?>"><?= $message ?></span></td>
      <td><?= htmlspecialchars($s['time']) ?></td>
      <td>
        <form method="POST" style="display:inline;" onsubmit="return confirmDelete(<?= $i ?>)">
          <input type="hidden" name="delete_index" value="<?= $i ?>">
          <input type="hidden" name="password" id="passwordField<?= $i ?>">
          <button type="submit" class="btn btn-delete">🗑 Delete</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
  <?php endif; ?>
</div>

<script>
function searchTable() {
  let input = document.getElementById("search").value.toLowerCase();
  let rows = document.querySelectorAll("#tbl tr:not(:first-child)");
  rows.forEach(row => {
    let name = row.cells[1].textContent.toLowerCase();
    row.style.display = name.includes(input) ? "" : "none";
  });
}

function confirmDelete(i) {
  const pwd = prompt("👉 Injiza password kugirango usibe uyu munyeshuri:");
  if (pwd === null || pwd.trim() === "") return false;
  document.getElementById("passwordField" + i).value = pwd;
  return true;
}
</script><center>
<p>Deal ETEFOP SCHOOL MANAGER Click here to <a href="weekend.php"><h1>weekend</h1></a>to get the weekend for the etefop students
<br><a href="official.php">Over all</a> reba ibyisumbuyeho</p>
</body></center>
</html>
