<?php
// Primary, session-based login (safe: prepared statement + password_verify).
// Accepts both stored hash formats (legacy MD5 seed accounts and modern
// bcrypt accounts from register.php). POST handled before output so success
// can redirect. Vulnerability/logic is unchanged from before — presentation
// and copy only.
require __DIR__ . '/includes/db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($mysqli, 'SELECT id, username, role, password FROM users WHERE username=?');
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    $ok = false; $row = null;
    if ($row = mysqli_fetch_assoc($res)) {
        $stored = (string)$row['password'];
        if (preg_match('/^[a-f0-9]{32}$/i', $stored)) {
            $ok = hash_equals(strtolower($stored), md5($password));
        } else {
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
    $error = 'Invalid username or password.';
}

$justRegistered = isset($_GET['registered']);
$page_title = 'Sign in — Chapter & Verse';
require __DIR__ . '/includes/header.php';
?>
<div class="max-w-md mx-auto">
  <h1 class="text-3xl font-semibold tracking-tight text-center">Welcome back</h1>
  <p class="mt-2 text-center text-neutral-600">Sign in to pick up where you left off.</p>

  <div class="card mt-8">
    <?php if ($justRegistered): ?>
      <div class="notice-ok mb-5">Account created — please sign in.</div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="notice-error mb-5"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post">
      <label class="field-label" for="username">Username</label>
      <input class="input" id="username" name="username" autofocus required>

      <label class="field-label" for="password">Password</label>
      <input class="input" id="password" name="password" type="password" required>

      <div class="mt-6">
        <button type="submit" class="btn w-full">Sign in</button>
      </div>
    </form>

    <p class="mt-6 text-sm text-neutral-600 text-center">
      New here? <a href="/register.php" class="link-underline">Create an account</a>
    </p>
  </div>

  <p class="mt-5 text-center text-xs text-neutral-400">
    Member since before 2021? <a href="/vuln-sqli/login.php" class="underline underline-offset-2 hover:text-neutral-600">Use legacy account access</a>.
  </p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
