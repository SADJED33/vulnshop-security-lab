<?php
// =====================================================================
//  LEGACY LOGIN  (vulnerable code UNCHANGED — the username is still
//  concatenated straight into the SQL string; auth-bypass / UNION point).
//  Only the surrounding copy + styling were made to look like an ordinary
//  "legacy account" sign-in. No change to the vulnerable query or flow.
// =====================================================================
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/header.php';

$msg = ''; $msg_kind = 'error'; $query = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = md5($_POST['password'] ?? '');

    // --- THE VULNERABILITY: string-concatenated SQL (unchanged) ---
    $query = "SELECT id, username, role FROM users WHERE username='$u' AND password='$p'";

    $res = mysqli_query($mysqli, $query);
    if ($res === false) {
        $msg = 'We could not sign you in right now. Please try again.'; // generic (no SQL leak)
    } elseif ($row = mysqli_fetch_assoc($res)) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role']     = $row['role'];
        $msg = 'Welcome back, ' . $row['username'] . '.';
        $msg_kind = 'ok';
    } else {
        $msg = 'Invalid username or password.';
    }
}
?>
<div class="max-w-md mx-auto">
  <h1 class="text-3xl font-semibold tracking-tight text-center">Legacy account access</h1>
  <p class="mt-2 text-center text-neutral-600">For members who joined before our 2021 refresh.</p>

  <div class="card mt-8">
    <?php if ($msg): ?>
      <div class="<?php echo $msg_kind === 'ok' ? 'notice-ok' : 'notice-error'; ?> mb-5"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>
    <?php if ($msg_kind === 'ok'): ?>
      <p class="text-center"><a href="/index.php" class="btn">Continue</a></p>
    <?php else: ?>
      <form method="post">
        <label class="field-label" for="username">Username</label>
        <input class="input" id="username" name="username" autofocus>

        <label class="field-label" for="password">Password</label>
        <input class="input" id="password" name="password" type="password">

        <div class="mt-6">
          <button type="submit" class="btn w-full">Sign in</button>
        </div>
      </form>
      <p class="mt-6 text-sm text-neutral-600 text-center">
        Joined more recently? <a href="/login.php" class="link-underline">Use the standard sign-in</a>
      </p>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
