<?php
// =====================================================================
//  PROFILE PICTURE UPLOAD  (vulnerable code UNCHANGED — still trusts the
//  client filename via basename(), no extension/MIME/content checks, and
//  saves into a web-accessible, PHP-executing dir). Only copy + styling
//  changed so it reads as an avatar uploader.
//
//  ACCESS GATE (new): this feature is admin-only. The gate runs BEFORE any
//  output so unauthorized users are redirected, not shown the form. The
//  upload vulnerability itself below is UNCHANGED — only the auth check in
//  front of it is new. This is what makes the upload reachable only after
//  the attacker has logged in as admin (step 3 of the chain).
// =====================================================================
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /login.php');
    exit;
}
require __DIR__ . '/../includes/header.php';

$UP_DIR = __DIR__ . '/uploads';
$msg = ''; $link = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    // THE VULNERABILITY: trust the client filename, no validation at all.
    $name = basename($_FILES['file']['name']);
    $dest = $UP_DIR . '/' . $name;
    if (move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
        $msg  = 'Your picture has been uploaded.';
        $link = '/vuln-upload/uploads/' . rawurlencode($name);
    } else {
        $msg = 'Upload failed. Please try again.';
    }
}

// list existing uploads
$files = array_values(array_filter(scandir($UP_DIR) ?: [], function ($f) {
    return $f !== '.' && $f !== '..' && $f !== '.gitkeep' && $f !== 'index.html';
}));
?>
<div class="max-w-xl mx-auto">
  <h1 class="text-3xl font-semibold tracking-tight">Store media</h1>
  <p class="mt-2 text-neutral-600">Upload artwork and images used across the storefront.</p>

  <div class="card mt-8">
    <?php if ($msg): ?>
      <div class="notice-ok mb-5"><?php echo htmlspecialchars($msg); ?></div>
      <?php if ($link): ?>
        <div class="mb-5 flex items-center gap-4">
          <img src="<?php echo htmlspecialchars($link); ?>" alt="Your picture"
               class="h-20 w-20 rounded-full object-cover bg-neutral-100 border border-neutral-200"
               onerror="this.style.display='none'">
          <a href="<?php echo htmlspecialchars($link); ?>" class="link-underline text-sm">View uploaded file</a>
        </div>
      <?php endif; ?>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <label class="field-label" for="file">Choose an image</label>
      <input type="file" name="file" id="file"
             class="block w-full text-sm text-neutral-600 file:mr-4 file:rounded-full file:border-0 file:bg-neutral-900 file:px-5 file:py-2.5 file:text-sm file:font-medium file:text-white hover:file:bg-neutral-800 file:cursor-pointer">
      <div class="mt-5"><button type="submit" class="btn">Upload picture</button></div>
    </form>
  </div>

  <?php if ($files): ?>
    <div class="card mt-6">
      <h2 class="font-semibold">Your recent uploads</h2>
      <div class="mt-4 flex flex-wrap gap-2">
        <?php foreach ($files as $f): ?>
          <a href="/vuln-upload/uploads/<?php echo rawurlencode($f); ?>"
             class="inline-flex items-center rounded-full border border-neutral-300 px-3 py-1.5 text-sm text-neutral-700 hover:border-neutral-900 transition-colors">
            <?php echo htmlspecialchars($f); ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
