<?php
// =====================================================================
//  BOOK SEARCH  (vulnerable code UNCHANGED — the search term is still
//  concatenated into the SELECT; the UNION-injection / INTO OUTFILE
//  vector is intact). Only the surrounding copy + styling changed so it
//  reads as an ordinary catalogue search. Results are still rendered, so
//  the returned columns remain visible on the page.
// =====================================================================
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/header.php';

$q = $_GET['q'] ?? '';
$query = '';
$rows = [];
$err = '';
if ($q !== '') {
    // --- THE VULNERABILITY: string-concatenated SQL (unchanged) ---
    $query = "SELECT id, title, price FROM books WHERE title LIKE '%$q%'";
    $res = mysqli_query($mysqli, $query);
    if ($res === false) {
        $err = mysqli_error($mysqli);       // captured, not shown to visitors
    } else {
        while ($r = mysqli_fetch_row($res)) { $rows[] = $r; }
    }
}
?>
<div class="max-w-3xl mx-auto">
  <h1 class="text-3xl sm:text-4xl font-semibold tracking-tight">Search the catalogue</h1>
  <p class="mt-2 text-neutral-600">Find a title by name.</p>

  <form method="get" class="mt-6 flex items-center gap-2">
    <input name="q" value="<?php echo htmlspecialchars($q); ?>" class="input" placeholder="e.g. Clean Code" autofocus>
    <button type="submit" class="btn">Search</button>
  </form>

  <?php if ($q !== ''): ?>
    <div class="mt-8">
      <?php if ($rows): ?>
        <p class="text-sm text-neutral-500 mb-4"><?php echo count($rows); ?> result<?php echo count($rows) === 1 ? '' : 's'; ?> for “<?php echo htmlspecialchars($q); ?>”</p>
        <ul class="divide-y divide-neutral-200 border-y border-neutral-200">
          <?php foreach ($rows as $r): ?>
            <li class="py-4 flex items-center justify-between gap-4">
              <span class="font-medium"><?php echo htmlspecialchars((string)($r[1] ?? '')); ?></span>
              <span class="text-neutral-500 shrink-0">$<?php echo htmlspecialchars((string)($r[2] ?? '')); ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <div class="card"><p class="text-neutral-600">No books matched your search. Try a different title.</p></div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
