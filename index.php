<?php
$files = glob("*.zip"); // يجيب كل ملفات zip من نفس المجلد
?>
<!doctype html>
<html lang="ar">
<head>
  <meta charset="utf-8">
  <title>Resource Packs</title>
  <style>
    body { font-family: sans-serif; background:#111; color:#eee; padding:20px; }
    h1 { font-size:20px; }
    a { color:#4af; text-decoration:none; }
    a:hover { text-decoration:underline; }
    ul { list-style:none; padding:0; }
    li { margin:5px 0; }
  </style>
</head>
<body>
  <h1>ملفات الريسوس باك المتاحة</h1>
  <ul>
    <?php foreach($files as $f): ?>
      <li><a href="<?php echo urlencode($f); ?>"><?php echo htmlspecialchars($f); ?></a></li>
    <?php endforeach; ?>
  </ul>
</body>
</html>
