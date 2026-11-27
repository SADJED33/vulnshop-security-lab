<?php
// =====================================================================
//  ATTACK 1 (part A) — VULNERABLE LOGIN
//  The username is concatenated straight into the SQL string with no
//  escaping or parameterisation. Classic authentication-bypass and
//  UNION injection point.
//
//  NOTE on the password: the app hashes the submitted password with MD5
//  before concatenation, so the password FIELD is not a clean injection
//  point (your payload would get MD5'd). The USERNAME field is the
//  injection point used in all PoCs.
// =====================================================================
require __DIR__ . '/../includes/db.php';      // DB first: a DB outage dies cleanly,
require __DIR__ . '/../includes/header.php';  // before any page HTML is emitted.

$msg = ''; $query = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = md5($_POST['password'] ?? '');

    // --- THE VULNERABILITY: string-concatenated SQL ---
    $query = "SELECT id, username, role FROM users WHERE username='$u' AND password='$p'";

    $res = mysqli_query($mysqli, $query);
    if ($res === false) {
        $msg = 'SQL error: ' . mysqli_error($mysqli);   // verbose errors (helps the attacker)
    } elseif ($row = mysqli_fetch_assoc($res)) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role']     = $row['role'];
        $msg = 'Login OK — welcome ' . $row['username'] . ' (role: ' . $row['role'] . ')';
    } else {
        $msg = 'Invalid credentials.';
    }
}
?>
<h1>Legacy Login <span class="warn">(vulnerable)</span></h1>
<div class="card">
  <?php if ($msg): ?><p class="warn"><?php echo htmlspecialchars($msg); ?></p><?php endif; ?>
  <?php if ($query): ?><p>Executed query:<br><code><?php echo htmlspecialchars($query); ?></code></p><?php endif; ?>
  <form method="post">
    <label>Username</label><input name="username" autofocus>
    <label>Password</label><input name="password" type="password">
    <p><button type="submit">Sign in</button></p>
  </form>
  <p class="warn">Hint for the lab: the username field is concatenated into
  <code>SELECT ... WHERE username='$u' AND password='$p'</code>.</p>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
