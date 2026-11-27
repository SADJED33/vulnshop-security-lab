<?php
// =====================================================================
//  ATTACK 2 (part A) — STORED XSS
//  Comment body is inserted verbatim and later echoed with NO output
//  encoding and NO Content-Security-Policy. Any HTML/JS in a comment is
//  stored and executes in every visitor's browser (including the admin).
// =====================================================================
require __DIR__ . '/../includes/db.php';      // DB first: a DB outage dies cleanly,
require __DIR__ . '/../includes/header.php';  // before any page HTML is emitted.

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['body'])) {
    $body = $_POST['body'];
    // user_id: use the logged-in user if any, else 2 (alice) so anonymous
    // lab users can still post. Prepared here (SQLi is not this module's point).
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
?>
<h1>Comments <span class="warn">(stored XSS)</span></h1>
<div class="card">
  <form method="post">
    <label>Leave a comment</label>
    <textarea name="body" rows="3" cols="60" placeholder="Say something..."></textarea>
    <p><button type="submit">Post comment</button></p>
  </form>
  <p class="warn">No output encoding, no CSP. Try posting:
  <code>&lt;script&gt;alert(document.cookie)&lt;/script&gt;</code></p>
</div>

<div class="card">
  <h2>Recent comments</h2>
  <?php while ($row = mysqli_fetch_assoc($res)): ?>
    <div style="border-bottom:1px solid #2a2f3a;padding:8px 0">
      <b><?php echo htmlspecialchars($row['username']); ?></b>
      <span class="who"><?php echo htmlspecialchars($row['created']); ?></span>
      <div>
        <?php /* THE VULNERABILITY: raw, unencoded output */ ?>
        <?php echo $row['body']; ?>
      </div>
    </div>
  <?php endwhile; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
