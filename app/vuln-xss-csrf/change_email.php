<?php
// =====================================================================
//  ATTACK 2 (part B) — CSRF-VULNERABLE STATE CHANGE
//  Updates the logged-in user's email on POST. There is:
//    * NO anti-CSRF token
//    * NO SameSite protection set on the session cookie (see Dockerfile php.ini)
//    * NO re-authentication / origin check
//  so any cross-origin POST carrying the victim's session cookie succeeds.
//  Combined with the stored XSS in comment.php, the forged POST is fired
//  automatically from within the victim's own authenticated session.
// =====================================================================
require __DIR__ . '/../includes/db.php';      // DB first: a DB outage dies cleanly,
require __DIR__ . '/../includes/header.php';  // before any page HTML is emitted.

$u = current_user();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$u) { http_response_code(401); die('Not logged in.'); }
    $email = $_POST['email'] ?? '';
    // THE VULNERABILITY: state change with no CSRF token check.
    $stmt = mysqli_prepare($mysqli, 'UPDATE users SET email=? WHERE id=?');
    mysqli_stmt_bind_param($stmt, 'si', $email, $u['id']);
    mysqli_stmt_execute($stmt);
    $msg = 'Email updated to ' . $email;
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
<h1>Account Email <span class="warn">(no CSRF protection)</span></h1>
<div class="card">
  <?php if (!$u): ?>
    <p class="warn">You must <a href="/login.php">log in</a> to change your email.</p>
  <?php else: ?>
    <?php if ($msg): ?><p class="warn"><?php echo htmlspecialchars($msg); ?></p><?php endif; ?>
    <p>Current email for <b><?php echo htmlspecialchars($u['username']); ?></b>:
       <code><?php echo htmlspecialchars($curEmail); ?></code></p>
    <form method="post">
      <label>New email</label><input name="email" type="email">
      <p><button type="submit">Update email</button></p>
    </form>
    <p class="warn">Note: this form has no hidden CSRF token — the POST can be forged from any origin.</p>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
