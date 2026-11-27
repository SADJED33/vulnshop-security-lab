<?php
// Shared, session-based application login.
// This "main" login is SAFE on purpose: it uses a prepared statement and is
// the legitimate way the admin/victim establishes the session that Attack 2
// (XSS -> CSRF) later rides on. The deliberately INSECURE login lives in
// /vuln-sqli/login.php.
//
// It accepts BOTH stored hash formats so the whole journey works:
//   * seed accounts (admin/alice) are unsalted MD5 (32 hex) -> kept weak on
//     purpose for Attack 1's dump-and-crack PoC;
//   * accounts made via register.php are bcrypt from password_hash().
require __DIR__ . '/includes/db.php';      // DB first: a DB outage dies cleanly,
require __DIR__ . '/includes/header.php';  // before any page HTML is emitted.

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Parameterised lookup by username only; verify the hash in PHP.
    $stmt = mysqli_prepare($mysqli, 'SELECT id, username, role, password FROM users WHERE username=?');
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    $ok = false; $row = null;
    if ($row = mysqli_fetch_assoc($res)) {
        $stored = (string)$row['password'];
        if (preg_match('/^[a-f0-9]{32}$/i', $stored)) {
            // legacy unsalted-MD5 seed account (constant-time compare)
            $ok = hash_equals(strtolower($stored), md5($password));
        } else {
            // modern bcrypt/argon2 account from register.php
            $ok = password_verify($password, $stored);
        }
    }

    if ($ok && $row) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role']     = $row['role'];
        header('Location: /index.php');
        exit;
    }
    $msg = 'Invalid credentials.';
}
?>
<h1>Login</h1>
<div class="card">
  <?php if ($msg): ?><p class="warn"><?php echo htmlspecialchars($msg); ?></p><?php endif; ?>
  <form method="post">
    <label>Username</label><input name="username" autofocus>
    <label>Password</label><input name="password" type="password">
    <p><button type="submit">Sign in</button></p>
  </form>
  <p>Don't have an account? <a href="/register.php">Register</a></p>
  <p class="warn">This page is safe (prepared statement + password_verify). For the SQLi exercise use <a href="/vuln-sqli/login.php">the legacy login</a>.</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
