<?php
$dataFile = 'data.json';
$records = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

// Kubara amakosa kuri buri munyeshuri
$counts = [];
foreach ($records as $r) {
    $n = strtolower(trim($r['name']));
    $counts[$n] = ($counts[$n] ?? 0) + 1;
}

// Abanyeshuri bageze ku makosa >= 3
$toAlert = [];
foreach ($counts as $n => $c) {
    if ($c >= 3) {
        $toAlert[$n] = $c;
    }
}
?>
<!DOCTYPE html>
<html lang="rw">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ETEFOP TSS - Urutonde rw'abanyeshuri</title>
<style>
:root{--primary:#0b63b7;--danger:#d9534f;}
*{box-sizing:border-box}
body{margin:0;font-family:Segoe UI,Arial,sans-serif;background:#eef4fb;color:#222;}
.header{
  background:linear-gradient(90deg,var(--primary),#0760a6);
  color:#fff;padding:12px 18px;display:flex;align-items:center;gap:16px;box-shadow:0 3px 8px rgba(0,0,0,0.08);
}
.header img{height:64px;width:64px;border-radius:8px;object-fit:cover;border:2px solid rgba(255,255,255,0.15);}
.header .title{font-size:1.2rem;font-weight:700;}
.container{max-width:1100px;margin:28px auto;background:#fff;padding:20px;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,0.06);}
.controls{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px;}
.controls .search{flex:1}
.search input{width:100%;padding:10px;border-radius:8px;border:1px solid #cfd8e3;font-size:1rem;}
.table-wrap{overflow:auto}
table{width:100%;border-collapse:collapse;min-width:720px}
th,td{padding:10px;border:1px solid #e6eef8;text-align:left;vertical-align:middle;}
th{background:var(--primary);color:#fff;text-transform:uppercase;font-size:0.85rem}
tr:nth-child(even){background:#fbfdff}
.alert-box{margin-top:18px;padding:14px;border-radius:10px;background:#fff6f6;border-left:6px solid var(--danger);font-family:monospace;white-space:pre-line;}
.badge{display:inline-block;background:var(--danger);color:#fff;padding:6px 10px;border-radius:6px;font-weight:700;margin-left:8px}
.link a{display:inline-block;background:#198754;color:#fff;padding:8px 12px;border-radius:8px;text-decoration:none}
@media(max-width:780px){
  .header img{height:54px;width:54px}
  table{font-size:0.95rem}
}
</style>
</head>
<body>

<!-- Header with logo -->
<div class="header">
  <img src="etefop.png" alt="ETEFOP Logo">
  <div>
    <div class="title">ETEFOP TSS Ruhengeri</div>
    <div style="font-size:0.92rem;opacity:0.95;">Urutonde rw'abanyeshuri n'amakosa yabo</div>
  </div>
</div>

<div class="container">
  <div class="controls">
    <div class="search">
      <input type="text" id="searchInput" placeholder="🔍 Shakisha umunyeshuri (izina)...">
    </div>
    <div class="link">
      <a href="form.php">↩ Andika Ikosa Rishya</a>
    </div>
  </div>

  <div class="table-wrap">
    <?php if (empty($records)): ?>
      <p>Nta makosa arabikwa.</p>
    <?php else: ?>
      <table id="studentsTable" aria-live="polite">
        <thead>
          <tr>
            <th>#</th>
            <th>Amazina</th>
            <th>Trade</th>
            <th>Level</th>
            <th>Ikosa</th>
            <th>Igihe</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach (array_reverse($records) as $i => $r): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($r['name']) ?></td>
            <td><?= htmlspecialchars($r['trade']) ?></td>
            <td><?= htmlspecialchars($r['level']) ?></td>
            <td><?= htmlspecialchars($r['mistake']) ?></td>
            <td><?= htmlspecialchars($r['time']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

  <?php if (!empty($toAlert)): ?>
  <div class="alert-box" role="alert">
    🚨 <strong>ETEFOP DISCIPLINE ALERT</strong> 🚨
    ---------------------------------------------------------
    <?php foreach ($toAlert as $name => $count): ?>
      Umunyeshuri witwa <strong><?= ucwords($name) ?></strong> amaze kugira amakosa <strong><?= $count ?></strong>.
      👉 Iyi sisiteme ivuga ko <strong><?= ucwords($name) ?></strong> agomba guhagarikwa no gufatirwa ibihano byemejwe n'ishuri.
      <span class="badge">AMAKOSA ≥ 3</span>

      <?php echo "\n\n"; ?>
    <?php endforeach; ?>
    ---------------------------------------------------------
    (Amakuru abitswe muri <code>data.json</code>).
  </div>
  <?php endif; ?>

</div>

<script>
// Live search
const search = document.getElementById('searchInput');
search.addEventListener('keyup', function() {
  const q = this.value.toLowerCase().trim();
  const rows = document.querySelectorAll('#studentsTable tbody tr');
  rows.forEach(r => {
    const name = r.cells[1].textContent.toLowerCase();
    r.style.display = name.includes(q) ? '' : 'none';
  });
});

</script><center>
Deal DISPLINE OFFICE or SCHOOL MANAGER if her/his want to writte the student that apply the permission 
you can use the following simple form
<a href="index.php"><h1>permission's services</h1></a>
</body><button>click her to print the permission^//</button></center>





