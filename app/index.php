<?php require __DIR__ . '/includes/header.php'; ?>
<h1>VulnShop</h1>
<p class="warn">⚠ Intentionally vulnerable application — university cybersecurity lab. Run only on an isolated host/VM. Do not expose to the internet.</p>

<div class="card">
  <h2>Attack 1 — SQL Injection → Webshell → root</h2>
  <p>A login that concatenates user input into SQL, plus a product search vulnerable to UNION-based extraction and <code>INTO OUTFILE</code> webshell drop.</p>
  <p><a href="/vuln-sqli/login.php">▶ Vulnerable login</a> &nbsp;|&nbsp; <a href="/vuln-sqli/search.php">▶ Product search</a></p>
</div>

<div class="card">
  <h2>Attack 2 — Stored XSS → CSRF</h2>
  <p>A comment feature that echoes raw HTML (stored XSS) chained into a CSRF against an email-change endpoint that has no anti-CSRF token.</p>
  <p><a href="/vuln-xss-csrf/comment.php">▶ Comments</a> &nbsp;|&nbsp; <a href="/vuln-xss-csrf/change_email.php">▶ Account email</a></p>
</div>

<div class="card">
  <h2>Attack 3 — Unrestricted Upload → RCE</h2>
  <p>An upload form with no extension/MIME/content checks, saving into a web-accessible directory where PHP executes.</p>
  <p><a href="/vuln-upload/upload.php">▶ File upload</a></p>
</div>

<div class="card">
  <h2>Accounts (for instructor verification only)</h2>
  <table>
    <tr><th>Username</th><th>Password</th><th>Role</th></tr>
    <tr><td>admin</td><td>S3cureAdmin!</td><td>admin</td></tr>
    <tr><td>alice</td><td>password123</td><td>user</td></tr>
  </table>
  <p class="warn">The attacker is assumed NOT to know these; the exercises bypass/extract them.</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
