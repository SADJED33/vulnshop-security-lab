<?php
// =====================================================================
//  ACCOUNT SETTINGS  (vulnerable code UNCHANGED — the email update is a
//  POST with NO anti-CSRF token, no origin check; the CSRF sink is intact
//  and still keyed off the session cookie). Only copy + styling changed.
// =====================================================================
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/header.php';

$u = current_user();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$u) { http_response_code(401); die('Not logged in.'); }
    $email = $_POST['email'] ?? '';
    // THE VULNERABILITY: state change with no CSRF token check (unchanged).
    $stmt = mysqli_prepare($mysqli, 'UPDATE users SET email=? WHERE id=?');
    mysqli_stmt_bind_param($stmt, 'si', $email, $u['id']);
    mysqli_stmt_execute($stmt);
    $msg = 'Your email has been updated.';
}

// current stored email
$curEmail = '';
if ($u) {
    $stmt = mysqli_prepare($mysqli, 'SELECT email FROM users WHERE id=?');
    mysqli_stmt_bind_param($stmt, 'i', $u['id']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $curEmail);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
}
?>
<div class="max-w-xl mx-auto">
  <h1 class="text-3xl font-semibold tracking-tight">Account settings</h1>
  <p class="mt-2 text-neutral-600">Manage your profile and contact details.</p>

  <?php if (!$u): ?>
    <div class="card mt-8 text-center">
      <p class="text-neutral-700">Please <a href="/login.php" class="link-underline">sign in</a> to manage your account.</p>
    </div>
  <?php else: ?>
    <div class="card mt-8">
      <h2 class="font-semibold text-lg">Contact email</h2>
      <?php if ($msg): ?><div class="notice-ok my-4"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
      <p class="mt-2 text-sm text-neutral-600">Signed in as <span class="font-medium text-neutral-900"><?php echo htmlspecialchars($u['username']); ?></span>.
         Current email: <span class="font-medium text-neutral-900"><?php echo htmlspecialchars($curEmail); ?></span></p>
      <form method="post" class="mt-4">
        <label class="field-label" for="email">New email address</label>
        <input class="input" id="email" name="email" type="email" placeholder="you@example.com">
        <div class="mt-5"><button type="submit" class="btn">Save changes</button></div>
      </form>
    </div>

    <?php if (($u['role'] ?? '') === 'admin'): ?>
    <div class="card mt-6 flex items-center justify-between gap-4">
      <div>
        <h2 class="font-semibold text-lg">Store photo</h2>
        <p class="mt-1 text-sm text-neutral-600">Upload artwork shown on the storefront.</p>
      </div>
      <a href="/vuln-upload/upload.php" class="btn-ghost shrink-0">Manage media</a>
    </div>
    <?php endif; ?>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
