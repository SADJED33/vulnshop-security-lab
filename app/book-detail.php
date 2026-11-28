<?php
// Book detail + reader. Content page (prepared statement, no user input in
// the query beyond a bound integer id). The reading view is gated on login.
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/catalog.php';
$page_title = 'Reading — Chapter & Verse';
require __DIR__ . '/includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$book = null;
$stmt = mysqli_prepare($mysqli, 'SELECT id, title, price, cover FROM books WHERE id=?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$book = mysqli_fetch_assoc($res);

$user = current_user();
?>
<?php if (!$book): ?>
  <div class="card text-center">
    <h1 class="text-2xl font-semibold">We couldn’t find that book</h1>
    <p class="mt-2 text-neutral-600">It may have sold out or moved.</p>
    <p class="mt-5"><a href="/books.php" class="btn">Back to the shelves</a></p>
  </div>
<?php else: $m = cv_book_meta((int)$book['id']); ?>
  <nav class="mb-8 text-sm"><a href="/books.php" class="link-underline">← All books</a></nav>

  <div class="grid md:grid-cols-[260px_1fr] gap-8 sm:gap-12 items-start">
    <div class="overflow-hidden rounded-2xl bg-neutral-100 aspect-[3/4] shadow-sm">
      <img src="<?php echo htmlspecialchars($book['cover']); ?>"
           alt="<?php echo htmlspecialchars($book['title']); ?>"
           class="w-full h-full object-cover">
    </div>
    <div>
      <h1 class="text-3xl sm:text-4xl font-semibold tracking-tight leading-tight"><?php echo htmlspecialchars($book['title']); ?></h1>
      <p class="mt-2 text-lg text-neutral-500">by <?php echo htmlspecialchars($m['author']); ?></p>
      <p class="mt-5 text-neutral-700 leading-relaxed max-w-prose"><?php echo htmlspecialchars($m['blurb']); ?></p>
      <div class="mt-6 flex items-center gap-4">
        <span class="text-xl font-semibold">$<?php echo htmlspecialchars($book['price']); ?></span>
        <?php if (!$user): ?>
          <a href="/login.php" class="btn">Sign in to read</a>
        <?php else: ?>
          <a href="#reader" class="btn">Start reading</a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <section id="reader" class="mt-14 max-w-2xl mx-auto">
    <?php if (!$user): ?>
      <div class="card text-center">
        <h2 class="text-xl font-semibold">Members read for free</h2>
        <p class="mt-2 text-neutral-600">Sign in to open the first chapter of <em><?php echo htmlspecialchars($book['title']); ?></em>.</p>
        <div class="mt-5 flex items-center justify-center gap-3">
          <a href="/login.php" class="btn">Sign in</a>
          <a href="/register.php" class="btn-ghost">Create an account</a>
        </div>
      </div>
    <?php else: ?>
      <div class="flex items-baseline justify-between border-b border-neutral-200 pb-4 mb-8">
        <h2 class="text-sm font-medium uppercase tracking-widest text-neutral-500">Chapter One</h2>
        <span class="text-sm text-neutral-400">Reading as <?php echo htmlspecialchars($user['username']); ?></span>
      </div>
      <article class="prose-reader space-y-6 text-[1.075rem] leading-8 text-neutral-800">
        <?php foreach (cv_book_excerpt($book['title']) as $i => $p): ?>
          <p class="<?php echo $i === 0 ? 'first-letter:text-5xl first-letter:font-semibold first-letter:mr-2 first-letter:float-left first-letter:leading-none' : ''; ?>"><?php echo $p; ?></p>
        <?php endforeach; ?>
      </article>
      <div class="mt-12 pt-6 border-t border-neutral-200 text-center text-sm text-neutral-500">
        End of the free preview. <a href="/books.php" class="link-underline">Browse more books</a>.
      </div>
    <?php endif; ?>
  </section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
