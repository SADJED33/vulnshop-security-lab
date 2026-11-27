<?php
// Shared, session-based application login.
// This "main" login uses a prepared statement on purpose: it is the
// legitimate way the admin/victim establishes the session that Attack 2
// (XSS -> CSRF) later rides on. The deliberately INSECURE login lives in
// /vuln-sqli/login.php.
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/db.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = mysqli_prepare($mysqli, 'SELECT id, username, role FROM users WHERE username=? AND password=MD5(?)');
    mysqli_stmt_bind_param($stmt, 'ss', $username, $password);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($res)) {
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
  <p class="warn">This page is safe (prepared statement). For the SQLi exercise use <a href="/vuln-sqli/login.php">the legacy login</a>.</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
