<?php
// =====================================================================
//  ATTACK 3 — UNRESTRICTED FILE UPLOAD -> RCE
//  Accepts any file, uses only basename() on the client-supplied name,
//  and saves into ./uploads/ which is web-accessible and executes PHP.
//  No extension all/deny-list, no MIME check, no content inspection,
//  no size limit enforcement, no re-encoding. Upload shell.php -> run it.
// =====================================================================
require __DIR__ . '/../includes/header.php';

$UP_DIR = __DIR__ . '/uploads';
$msg = ''; $link = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    // THE VULNERABILITY: trust the client filename, no validation at all.
    $name = basename($_FILES['file']['name']);
    $dest = $UP_DIR . '/' . $name;
    if (move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
        $msg  = 'Uploaded: ' . $name;
        $link = '/vuln-upload/uploads/' . rawurlencode($name);
    } else {
        $msg = 'Upload failed.';
    }
}

// list existing uploads
$files = array_values(array_filter(scandir($UP_DIR) ?: [], function ($f) {
    return $f !== '.' && $f !== '..' && $f !== '.gitkeep' && $f !== 'index.html';
}));
?>
<h1>File Upload <span class="warn">(unrestricted)</span></h1>
<div class="card">
  <?php if ($msg): ?>
    <p class="warn"><?php echo htmlspecialchars($msg); ?></p>
    <?php if ($link): ?><p>→ <a href="<?php echo htmlspecialchars($link); ?>"><?php echo htmlspecialchars($link); ?></a></p><?php endif; ?>
  <?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <label>Choose a file</label>
    <input type="file" name="file">
    <p><button type="submit">Upload</button></p>
  </form>
  <p class="warn">No type checks. Upload a <code>.php</code> file and it will run.</p>
</div>

<div class="card">
  <h2>Uploaded files</h2>
  <?php if ($files): ?>
    <ul>
    <?php foreach ($files as $f): ?>
      <li><a href="/vuln-upload/uploads/<?php echo rawurlencode($f); ?>"><?php echo htmlspecialchars($f); ?></a></li>
    <?php endforeach; ?>
    </ul>
  <?php else: ?><p>None yet.</p><?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
