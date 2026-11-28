<?php
// Account registration (the safe path — not part of any attack chain).
// Passwords are stored with password_hash() (bcrypt) via a prepared INSERT.
// POST is handled before any output so a successful signup can redirect.
require __DIR__ . '/includes/db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$errors = [];
$old = ['username' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $confirm  = (string)($_POST['confirm'] ?? '');
    $old['username'] = $username;
    $old['email']    = $email;

    if ($username === '' || $email === '' || $password === '' || $confirm === '') {
        $errors[] = 'All fields are required.';
    }
    if ($username !== '' && strlen($username) > 64) {
        $errors[] = 'Username must be 64 characters or fewer.';
    }
    if ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 128)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($password !== '' && strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== '' && $password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($mysqli,
            "INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'user')");
        mysqli_stmt_bind_param($stmt, 'sss', $username, $hash, $email);
        if (@mysqli_stmt_execute($stmt)) {
            header('Location: /login.php?registered=1');
            exit;
        } elseif (mysqli_errno($mysqli) === 1062) {
            $errors[] = 'That username is already taken.';
        } else {
            $errors[] = 'Something went wrong. Please try again.';
        }
    }
}

$page_title = 'Create your account — Chapter & Verse';
require __DIR__ . '/includes/header.php';
?>
<div class="max-w-md mx-auto">
  <h1 class="text-3xl font-semibold tracking-tight text-center">Create your account</h1>
  <p class="mt-2 text-center text-neutral-600">Join Chapter &amp; Verse and read on any device.</p>

  <div class="card mt-8">
    <?php if ($errors): ?>
      <div class="notice-error mb-5">
        <ul class="list-disc list-inside space-y-1">
          <?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" id="signup" novalidate>
      <label class="field-label" for="username">Username</label>
      <input class="input" id="username" name="username" autofocus required
             value="<?php echo htmlspecialchars($old['username']); ?>">

      <label class="field-label" for="email">Email</label>
      <input class="input" id="email" name="email" type="email" required
             value="<?php echo htmlspecialchars($old['email']); ?>">

      <label class="field-label" for="password">Password</label>
      <input class="input" id="password" name="password" type="password" required minlength="8"
             placeholder="At least 8 characters">

      <label class="field-label" for="confirm">Confirm password</label>
      <input class="input" id="confirm" name="confirm" type="password" required>

      <p id="pw-hint" class="mt-2 text-sm text-red-600 hidden">Passwords do not match.</p>

      <div class="mt-6">
        <button type="submit" class="btn w-full">Create account</button>
      </div>
    </form>

    <p class="mt-6 text-sm text-neutral-600 text-center">
      Already have an account? <a href="/login.php" class="link-underline">Sign in</a>
    </p>
  </div>
</div>

<script>
  (function () {
    var form = document.getElementById('signup');
    var pw = document.getElementById('password');
    var cf = document.getElementById('confirm');
    var hint = document.getElementById('pw-hint');
    function check() {
      var mismatch = cf.value !== '' && pw.value !== cf.value;
      hint.classList.toggle('hidden', !mismatch);
      return !mismatch;
    }
    cf.addEventListener('input', check);
    pw.addEventListener('input', check);
    form.addEventListener('submit', function (e) {
      if (!form.checkValidity() || !check()) {
        e.preventDefault();
        if (!check()) cf.focus();
      }
    });
  })();
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
