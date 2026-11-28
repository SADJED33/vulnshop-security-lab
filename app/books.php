<?php
// Book catalogue (content page, not part of any attack chain).
// Reads the catalogue via a prepared statement — no user input in the query.
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/catalog.php';
$page_title = 'Books — Chapter & Verse';
require __DIR__ . '/includes/header.php';

$books = [];
$stmt = mysqli_prepare($mysqli, 'SELECT id, title, price, cover FROM books ORDER BY id');
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
while ($r = mysqli_fetch_assoc($res)) { $books[] = $r; }
?>
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
  <div>
    <h1 class="text-3xl sm:text-4xl font-semibold tracking-tight">The shelves</h1>
    <p class="mt-2 text-neutral-600">Hand-picked titles for people who build things.</p>
  </div>
  <form method="get" action="/vuln-sqli/search.php" class="flex items-center gap-2 w-full sm:w-auto">
    <input name="q" class="input sm:w-64" placeholder="Search the catalogue…">
    <button type="submit" class="btn">Search</button>
  </form>
</div>

<?php if ($books): ?>
  <div class="grid grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8">
    <?php foreach ($books as $b): $m = cv_book_meta((int)$b['id']); ?>
      <article class="group flex flex-col">
        <a href="/book-detail.php?id=<?php echo (int)$b['id']; ?>" class="block overflow-hidden rounded-2xl bg-neutral-100 aspect-[3/4]">
          <img src="<?php echo htmlspecialchars($b['cover']); ?>"
               alt="<?php echo htmlspecialchars($b['title']); ?>"
               class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
               loading="lazy">
        </a>
        <div class="mt-4 flex flex-col flex-1">
          <h2 class="font-semibold leading-snug"><?php echo htmlspecialchars($b['title']); ?></h2>
          <p class="text-sm text-neutral-500 mt-0.5"><?php echo htmlspecialchars($m['author']); ?></p>
          <div class="mt-3 flex items-center justify-between">
            <span class="font-medium">$<?php echo htmlspecialchars($b['price']); ?></span>
            <a href="/book-detail.php?id=<?php echo (int)$b['id']; ?>" class="btn !px-4 !py-2 text-xs">Read</a>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="card"><p class="text-neutral-600">The catalogue is empty right now. Please check back soon.</p></div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
