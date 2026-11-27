<?php
// =====================================================================
//  BOOK LISTING — content page, intentionally NOT vulnerable.
//  Reads the books catalogue via a prepared statement (no user input in
//  the query at all) and renders a simple grid. This page is not part of
//  any attack chain; the vulnerable search lives in /vuln-sqli/search.php.
// =====================================================================
require __DIR__ . '/includes/db.php';      // DB first: a DB outage dies cleanly,
require __DIR__ . '/includes/header.php';  // before any page HTML is emitted.

$books = [];
$stmt = mysqli_prepare($mysqli, 'SELECT id, title, price, cover FROM books ORDER BY id');
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
while ($r = mysqli_fetch_assoc($res)) { $books[] = $r; }
?>
<h1>Books</h1>
<div class="card">
  <p>Our catalogue. Looking for something specific? Try the
     <a href="/vuln-sqli/search.php">product search</a>.</p>
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:18px;margin-top:12px">
    <?php foreach ($books as $b): ?>
      <div style="background:#0f1115;border:1px solid #2a2f3a;border-radius:10px;overflow:hidden;display:flex;flex-direction:column">
        <img src="<?php echo htmlspecialchars($b['cover']); ?>"
             alt="<?php echo htmlspecialchars($b['title']); ?>"
             style="width:100%;height:230px;object-fit:cover;background:#171b22">
        <div style="padding:10px 12px;display:flex;flex-direction:column;gap:6px;flex:1">
          <div style="font-weight:600;line-height:1.3"><?php echo htmlspecialchars($b['title']); ?></div>
          <div class="who">$<?php echo htmlspecialchars($b['price']); ?></div>
          <div style="margin-top:auto">
            <a href="/vuln-sqli/search.php?q=<?php echo urlencode($b['title']); ?>">View</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php if (!$books): ?><p>No books in the catalogue yet.</p><?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
