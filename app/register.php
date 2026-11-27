<?php
// =====================================================================
//  REGISTRATION — the SAFE path (intentionally NOT one of the 3 attacks).
//  Username + password only. The password is stored with password_hash()
//  (bcrypt, per-user salt) via a prepared INSERT. No concatenation, no
//  MD5, no vulnerability introduced here.
// =====================================================================
require __DIR__ . '/includes/db.php';      // DB first: a DB outage dies cleanly,
require __DIR__ . '/includes/header.php';  // before any page HTML is emitted.

$msg = ''; $ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $msg = 'Username and password are required.';
    } elseif (strlen($username) > 64) {
        $msg = 'Username too long (max 64).';
    } else {
        // SAFE: bcrypt hash + parameterised insert.
        $hash  = password_hash($password, PASSWORD_DEFAULT);
        $email = $username . '@users.lab.local';
        $stmt  = mysqli_prepare($mysqli,
            "INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'user')");
        mysqli_stmt_bind_param($stmt, 'sss', $username, $hash, $email);
        if (@mysqli_stmt_execute($stmt)) {
            $ok  = true;
            $msg = 'Account created. You can now log in.';
        } elseif (mysqli_errno($mysqli) === 1062) {
            $msg = 'That username is already taken.';
        } else {
            $msg = 'Registration failed. Please try again.';
        }
    }
}
?>
<h1>Create an account</h1>
<div class="card">
  <?php if ($msg): ?><p class="warn"><?php echo htmlspecialchars($msg); ?></p><?php endif; ?>
  <?php if ($ok): ?>
    <p><a href="/login.php">→ Continue to login</a></p>
  <?php else: ?>
    <form method="post">
      <label>Username</label><input name="username" autofocus value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
      <label>Password</label><input name="password" type="password">
      <p><button type="submit">Register</button></p>
    </form>
  <?php endif; ?>
  <p>Already registered? <a href="/login.php">Log in</a></p>
  <p class="warn">Registration is the safe path: passwords are stored with
  <code>password_hash()</code> (bcrypt) via a prepared statement — no SQLi, no MD5.</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
