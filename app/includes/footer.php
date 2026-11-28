</main>

<footer class="border-t border-neutral-200 mt-8">
  <div class="max-w-5xl mx-auto px-5 sm:px-6 py-10 flex flex-col sm:flex-row items-center justify-between gap-5">
    <a href="/index.php" class="flex items-center gap-2.5">
      <?php cv_logo(22); ?>
      <span class="font-semibold tracking-tight">Chapter&nbsp;&amp;&nbsp;Verse</span>
    </a>
    <nav class="flex items-center gap-6 text-sm">
      <a class="link-underline" href="/books.php">Books</a>
      <a class="link-underline" href="/vuln-sqli/search.php">Search</a>
      <a class="link-underline" href="/vuln-xss-csrf/comment.php">Reviews</a>
      <a class="link-underline" href="/register.php">Register</a>
    </nav>
    <p class="text-sm text-neutral-500">© <?php echo date('Y'); ?> Chapter &amp; Verse. All rights reserved.</p>
  </div>
</footer>

</body>
</html>
