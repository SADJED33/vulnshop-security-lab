<?php
// Shared session bootstrap + nav bar. Included by every page.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function current_user() {
    return isset($_SESSION['user_id']) ? [
        'id'       => $_SESSION['user_id'],
        'username' => $_SESSION['username'] ?? '',
        'role'     => $_SESSION['role'] ?? 'user',
    ] : null;
}
$u = current_user();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>VulnShop — Security Lab</title>
<style>
  body{font-family:system-ui,Arial,sans-serif;margin:0;background:#0f1115;color:#e6e6e6}
  nav{background:#1b1f27;padding:12px 20px;display:flex;gap:18px;align-items:center;border-bottom:1px solid #2a2f3a}
  nav a{color:#7fd1ff;text-decoration:none;font-size:14px}
  nav a:hover{text-decoration:underline}
  .spacer{flex:1}
  .who{color:#9aa4b2;font-size:13px}
  .wrap{max-width:860px;margin:30px auto;padding:0 20px}
  h1,h2{color:#fff}
  .card{background:#171b22;border:1px solid #2a2f3a;border-radius:10px;padding:20px;margin:16px 0}
  input,textarea,button{font-size:14px;padding:8px 10px;border-radius:6px;border:1px solid #3a4150;background:#0f1115;color:#e6e6e6}
  button{background:#2563eb;border-color:#2563eb;color:#fff;cursor:pointer}
  label{display:block;margin:10px 0 4px;color:#9aa4b2;font-size:13px}
  .warn{color:#ffb86b;font-size:12px}
  code{background:#0b0d11;padding:1px 5px;border-radius:4px;color:#9ef0a2}
  table{width:100%;border-collapse:collapse;margin-top:10px}
  td,th{border:1px solid #2a2f3a;padding:8px;text-align:left;font-size:14px}
</style>
</head>
<body>
<nav>
  <a href="/index.php"><b>VulnShop</b></a>
  <a href="/books.php">Books</a>
  <a href="/vuln-sqli/login.php">SQLi</a>
  <a href="/vuln-sqli/search.php">Search</a>
  <a href="/vuln-xss-csrf/comment.php">Comments</a>
  <a href="/vuln-upload/upload.php">Upload</a>
  <span class="spacer"></span>
  <?php if ($u): ?>
    <span class="who">Logged in as <b><?php echo htmlspecialchars($u['username']); ?></b> (<?php echo htmlspecialchars($u['role']); ?>)</span>
    <a href="/logout.php">Logout</a>
  <?php else: ?>
    <a href="/login.php">Login</a>
  <?php endif; ?>
</nav>
<div class="wrap">
