<?php
// =====================================================================
//  READER REVIEWS  (vulnerable code UNCHANGED — the review body is still
//  stored verbatim and echoed with NO output encoding and NO CSP; this is
//  the stored-XSS sink). Only copy + styling changed. POST handling moved
//  ahead of output so the post/redirect/get actually redirects.
// =====================================================================
require __DIR__ . '/../includes/db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['body'])) {
    $body = $_POST['body'];
    $uid = $_SESSION['user_id'] ?? 2;
    $stmt = mysqli_prepare($mysqli, 'INSERT INTO comments (user_id, body) VALUES (?, ?)');
    mysqli_stmt_bind_param($stmt, 'is', $uid, $body);
    mysqli_stmt_execute($stmt);
    header('Location: /vuln-xss-csrf/comment.php');  // PRG
    exit;
}

$res = mysqli_query($mysqli,
    'SELECT c.body, u.username, c.created
       FROM comments c JOIN users u ON u.id=c.user_id
      ORDER BY c.id DESC');

$page_title = 'Reader reviews — Chapter & Verse';
require __DIR__ . '/../includes/header.php';
?>
<div class="max-w-2xl mx-auto">
  <h1 class="text-3xl sm:text-4xl font-semibold tracking-tight">Reader reviews</h1>
  <p class="mt-2 text-neutral-600">What our community is reading and loving.</p>

  <div class="card mt-8">
    <form method="post">
      <label class="field-label" for="body">Write a review</label>
      <textarea class="input" id="body" name="body" rows="3" placeholder="Share your thoughts on a book…"></textarea>
      <div class="mt-4"><button type="submit" class="btn">Post review</button></div>
    </form>
  </div>

  <div class="mt-10 space-y-6">
    <?php while ($row = mysqli_fetch_assoc($res)): ?>
      <article class="border-b border-neutral-200 pb-6">
        <div class="flex items-center gap-3">
          <div class="h-9 w-9 rounded-full bg-neutral-900 text-white grid place-items-center text-sm font-semibold">
            <?php echo htmlspecialchars(strtoupper(substr($row['username'], 0, 1))); ?>
          </div>
          <div>
            <div class="font-medium leading-tight"><?php echo htmlspecialchars($row['username']); ?></div>
            <div class="text-xs text-neutral-400"><?php echo htmlspecialchars($row['created']); ?></div>
          </div>
        </div>
        <div class="mt-3 text-neutral-800 leading-relaxed">
          <?php /* stored-XSS sink: raw, unencoded output (unchanged) */ ?>
          <?php echo $row['body']; ?>
        </div>
      </article>
    <?php endwhile; ?>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
