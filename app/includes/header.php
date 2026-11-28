<?php
// Shared session bootstrap + site chrome. Included by every non-home page.
// (Presentation only — no application/vulnerability logic lives here.)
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
$page_title = $page_title ?? 'Chapter & Verse';
// Reusable logo mark (same SVG + fill as the homepage).
function cv_logo($size = 26) {
    echo '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 256 256" fill="#1a1a1a" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">'
       . '<path d="M 144 256 L 27.598 256 L 144 139.598 Z M 256 207.5 L 200 256 L 200 56 L 0 56 L 48 0 L 256 0 Z M 0 204.402 L 0 112 L 92.402 112 Z" /></svg>';
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo htmlspecialchars($page_title); ?></title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com/3.4.16"></script>
<style type="text/tailwindcss">
  @layer components {
    .card         { @apply bg-white border border-neutral-200 rounded-2xl p-6 sm:p-8 shadow-sm; }
    .field-label  { @apply block text-sm font-medium text-neutral-700 mt-4 mb-1.5 first:mt-0; }
    .input        { @apply w-full rounded-lg border border-neutral-300 bg-white px-4 py-2.5 text-[15px] text-neutral-900 placeholder-neutral-400 transition focus:outline-none focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/10; }
    .btn          { @apply inline-flex items-center justify-center gap-2 text-sm font-medium text-white bg-neutral-900 rounded-full px-5 py-2.5 transition-colors hover:bg-neutral-800 cursor-pointer disabled:opacity-50; }
    .btn-ghost    { @apply inline-flex items-center justify-center gap-2 text-sm font-medium text-neutral-900 bg-white rounded-full px-5 py-2.5 border border-neutral-300 transition-colors hover:border-neutral-900 cursor-pointer; }
    .nav-link     { @apply text-sm font-medium text-neutral-900 transition-colors hover:text-neutral-500; }
    .link-underline { @apply font-semibold underline underline-offset-4 decoration-neutral-400 text-neutral-900 transition-colors hover:decoration-neutral-900; }
    .notice       { @apply rounded-lg border border-neutral-200 bg-neutral-50 px-4 py-3 text-sm text-neutral-700; }
    .notice-error { @apply rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700; }
    .notice-ok    { @apply rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800; }
  }
</style>
<style>
  body { font-family: 'Geist', sans-serif; }
</style>
</head>
<body class="min-h-screen flex flex-col bg-white text-neutral-900 antialiased">

<header class="sticky top-0 z-40 bg-white/90 backdrop-blur border-b border-neutral-200">
  <nav class="max-w-5xl mx-auto flex items-center justify-between px-5 sm:px-6 py-4">
    <a href="/index.php" class="flex items-center gap-2.5" aria-label="Chapter & Verse — home">
      <?php cv_logo(26); ?>
      <span class="text-base font-semibold tracking-tight text-neutral-900">Chapter&nbsp;&amp;&nbsp;Verse</span>
    </a>

    <div class="hidden md:flex items-center gap-8">
      <a class="nav-link" href="/books.php">Books</a>
      <a class="nav-link" href="/vuln-sqli/search.php">Search</a>
      <a class="nav-link" href="/vuln-xss-csrf/comment.php">Reviews</a>
    </div>

    <div class="flex items-center gap-4">
      <?php if ($u): ?>
        <a class="nav-link hidden sm:inline" href="/vuln-xss-csrf/change_email.php">Account</a>
        <span class="hidden lg:inline text-sm text-neutral-500">Hi, <?php echo htmlspecialchars($u['username']); ?></span>
        <a class="btn" href="/logout.php">Log out</a>
      <?php else: ?>
        <a class="nav-link hidden sm:inline" href="/register.php">Register</a>
        <a class="btn" href="/login.php">Sign in</a>
      <?php endif; ?>
    </div>
  </nav>
</header>

<main class="flex-1 w-full max-w-5xl mx-auto px-5 sm:px-6 py-10 sm:py-14">
