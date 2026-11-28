<?php
/**
 * Chapter & Verse — public homepage.
 * Standalone marketing page (keeps its own bespoke hero/marquee/drawer).
 * Session is read only to reflect signed-in state in the nav; no
 * application or vulnerability logic lives here.
 */
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$u = isset($_SESSION['user_id']) ? ($_SESSION['username'] ?? 'you') : null;
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Chapter &amp; Verse — Independent Bookshop</title>

<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />

<script src="https://cdn.tailwindcss.com/3.4.16"></script>
<style>
  body { font-family: 'Geist', sans-serif; }
  .ease-expo { transition-timing-function: cubic-bezier(0.16, 1, 0.3, 1); }
</style>
</head>

<body>
<div class="min-h-screen bg-white overflow-hidden">

  <!-- ============================ NAVBAR ============================ -->
  <nav class="fixed top-0 left-0 right-0 z-50 flex items-center justify-between px-4 sm:px-6 md:px-10 py-4 sm:py-5">
    <!-- Logo + wordmark -->
    <a href="/index.php" aria-label="Chapter & Verse — home" class="flex items-center">
      <svg width="28" height="28" viewBox="0 0 256 256" fill="#1a1a1a" xmlns="http://www.w3.org/2000/svg">
        <path d="M 144 256 L 27.598 256 L 144 139.598 Z M 256 207.5 L 200 256 L 200 56 L 0 56 L 48 0 L 256 0 Z M 0 204.402 L 0 112 L 92.402 112 Z" />
      </svg>
      <span class="ml-2.5 text-base font-semibold tracking-tight text-neutral-900">Chapter&nbsp;&amp;&nbsp;Verse</span>
    </a>

    <!-- Centered hamburger (2 lines) -->
    <button id="menuOpen" aria-label="Open menu"
      class="group absolute left-1/2 -translate-x-1/2 flex flex-col items-center justify-center gap-[5px] py-2">
      <span class="block h-[1.5px] w-6 bg-neutral-900 rounded-full transition-all duration-300 ease-expo group-hover:w-5"></span>
      <span class="block h-[1.5px] w-6 bg-neutral-900 rounded-full transition-all duration-300 ease-expo group-hover:w-5"></span>
    </button>

    <!-- Right CTA pill -->
    <a href="<?php echo $u ? '/vuln-xss-csrf/change_email.php' : '/login.php'; ?>"
      class="hidden sm:inline-block text-sm font-medium text-white bg-neutral-900 rounded-full px-5 py-2.5 transition-colors duration-300 hover:bg-neutral-800">
      <?php echo $u ? 'My account' : 'Sign in'; ?>
    </a>
  </nav>

  <!-- ============================ MENU OVERLAY ============================ -->
  <div id="overlay"
    class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[60] opacity-0 pointer-events-none transition-opacity duration-500 ease-expo"></div>

  <!-- Drawer -->
  <aside id="drawer"
    class="fixed inset-0 sm:inset-auto sm:top-0 sm:right-0 sm:h-full sm:w-full sm:max-w-sm bg-white z-[70]
           translate-x-full transition-transform duration-500 ease-expo
           flex flex-col px-6 sm:px-10 py-4 sm:py-5">

    <!-- Drawer header: close button (morphs to X) -->
    <div class="flex items-center justify-end">
      <button id="menuClose" aria-label="Close menu"
        class="group flex flex-col items-center justify-center gap-[5px] py-2 w-6">
        <span class="close-top block h-[1.5px] w-6 bg-neutral-900 rounded-full transition-all duration-500 ease-expo"></span>
        <span class="close-bot block h-[1.5px] w-6 bg-neutral-900 rounded-full transition-all duration-500 ease-expo"></span>
      </button>
    </div>

    <!-- Links -->
    <nav class="flex flex-col gap-5 mt-12 sm:mt-16">
      <a data-link href="/books.php" class="menu-link text-3xl font-medium text-neutral-900">Books</a>
      <a data-link href="/vuln-sqli/search.php" class="menu-link text-3xl font-medium text-neutral-900">Search</a>
      <a data-link href="/vuln-xss-csrf/comment.php" class="menu-link text-3xl font-medium text-neutral-900">Reviews</a>
      <?php if ($u): ?>
        <a data-link href="/vuln-xss-csrf/change_email.php" class="menu-link text-3xl font-medium text-neutral-900">Account</a>
        <a data-link href="/logout.php" class="menu-link text-3xl font-medium text-neutral-900">Log out</a>
      <?php else: ?>
        <a data-link href="/login.php" class="menu-link text-3xl font-medium text-neutral-900">Sign in</a>
      <?php endif; ?>
    </nav>

    <!-- Drawer CTA pill -->
    <div class="mt-auto">
      <a id="drawerCta" href="<?php echo $u ? '/books.php' : '/register.php'; ?>"
        class="inline-block text-sm font-medium text-white bg-neutral-900 rounded-full px-5 py-2.5 transition-all duration-500 ease-expo opacity-0 translate-y-2 hover:bg-neutral-800">
        <?php echo $u ? 'Browse books' : 'Create an account'; ?>
      </a>
    </div>
  </aside>

  <!-- ============================ HERO ============================ -->
  <header class="pt-24 sm:pt-28 pb-1 text-center px-4 sm:px-6">
    <h1 class="text-4xl sm:text-5xl md:text-7xl lg:text-[5.5rem] font-semibold tracking-tight text-neutral-900 leading-[1.05] max-w-3xl mx-auto">
      Books worth<br />your evenings
    </h1>
    <p class="mt-4 sm:mt-6 text-base sm:text-lg md:text-xl max-w-xl mx-auto leading-relaxed text-neutral-600">
      An independent bookshop for people who build things.
    </p>
  </header>

  <!-- ============================ MARQUEE ============================ -->
  <section class="relative py-4 overflow-hidden">
    <!-- Top curved mask -->
    <svg class="absolute top-0 left-0 w-full h-[80px] sm:h-[100px] z-10 pointer-events-none" viewBox="0 0 1440 100" preserveAspectRatio="none">
      <path d="M0 0H1440V50C1440 50 1200 100 720 100C240 100 0 50 0 50V0Z" fill="#ffffff" />
    </svg>
    <!-- Bottom curved mask -->
    <svg class="absolute bottom-0 left-0 w-full h-[80px] sm:h-[100px] z-10 pointer-events-none" viewBox="0 0 1440 100" preserveAspectRatio="none">
      <path d="M0 100H1440V50C1440 50 1200 0 720 0C240 0 0 50 0 50V100Z" fill="#ffffff" />
    </svg>

    <div id="track" class="flex w-max gap-3 sm:gap-4 py-4 select-none cursor-grab">
      <?php
        $covers = [
          ['src' => '/assets/covers/cover1.jpg', 'alt' => 'Clean Code'],
          ['src' => '/assets/covers/cover2.jpg', 'alt' => 'The Pragmatic Programmer'],
          ['src' => '/assets/covers/cover3.jpg', 'alt' => 'Design Patterns'],
          ['src' => '/assets/covers/cover4.jpg', 'alt' => "The Web Application Hacker's Handbook"],
          ['src' => '/assets/covers/cover5.jpg', 'alt' => 'Introduction to Algorithms'],
          ['src' => '/assets/covers/cover6.jpg', 'alt' => 'Hacking: The Art of Exploitation'],
        ];
        // Duplicate the set once for a seamless loop.
        foreach (array_merge($covers, $covers) as $c): ?>
          <a href="/books.php" class="w-60 h-80 sm:w-80 sm:h-[32rem] rounded-2xl overflow-hidden shrink-0 bg-neutral-100 block">
            <img src="<?php echo htmlspecialchars($c['src']); ?>"
                 alt="<?php echo htmlspecialchars($c['alt']); ?>"
                 class="w-full h-full object-cover" loading="lazy" draggable="false" />
          </a>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- ============================ BOTTOM SECTION ============================ -->
  <section class="text-center px-4 sm:px-6 pt-2 pb-12 sm:pb-16 max-w-2xl mx-auto">
    <p class="text-base sm:text-lg md:text-xl leading-relaxed text-neutral-700">
      Create a free account and read the opening chapter of any book in the shop — no apps, no paywalls, just the next good read.
    </p>
    <div class="mt-6 flex items-center justify-center gap-6">
      <a href="/books.php" class="font-semibold underline underline-offset-4 decoration-neutral-400 hover:decoration-neutral-900 transition-colors text-neutral-900">Browse the shelves</a>
      <a href="<?php echo $u ? '/books.php' : '/register.php'; ?>" class="font-semibold underline underline-offset-4 decoration-neutral-400 hover:decoration-neutral-900 transition-colors text-neutral-900"><?php echo $u ? 'Keep reading' : 'Create an account'; ?></a>
    </div>
  </section>

</div>

<script>
(function () {
  'use strict';

  /* ---------------------------- MENU ---------------------------- */
  var openBtn  = document.getElementById('menuOpen');
  var closeBtn = document.getElementById('menuClose');
  var overlay  = document.getElementById('overlay');
  var drawer   = document.getElementById('drawer');
  var links    = Array.prototype.slice.call(drawer.querySelectorAll('[data-link]'));
  var cta      = document.getElementById('drawerCta');
  var closeTop = drawer.querySelector('.close-top');
  var closeBot = drawer.querySelector('.close-bot');

  // Initial resting state for staggered links.
  links.forEach(function (l) {
    l.style.opacity = '0';
    l.style.transform = 'translateY(12px)';
    l.style.transition = 'opacity 500ms cubic-bezier(0.16,1,0.3,1), transform 500ms cubic-bezier(0.16,1,0.3,1)';
  });

  function openMenu() {
    document.body.style.overflow = 'hidden';
    overlay.classList.remove('opacity-0', 'pointer-events-none');
    overlay.classList.add('opacity-100');
    drawer.classList.remove('translate-x-full');

    // Close button morphs two lines into an X.
    closeTop.style.transform = 'translateY(3.25px) rotate(45deg)';
    closeBot.style.transform = 'translateY(-3.25px) rotate(-45deg)';

    // Staggered link entrance.
    links.forEach(function (l, i) {
      var delay = 150 + i * 60;
      setTimeout(function () {
        l.style.opacity = '1';
        l.style.transform = 'translateY(0)';
      }, delay);
    });

    // CTA fades in at 400ms.
    setTimeout(function () {
      cta.classList.remove('opacity-0', 'translate-y-2');
    }, 400);
  }

  function closeMenu() {
    document.body.style.overflow = '';
    overlay.classList.add('opacity-0', 'pointer-events-none');
    overlay.classList.remove('opacity-100');
    drawer.classList.add('translate-x-full');

    closeTop.style.transform = '';
    closeBot.style.transform = '';

    links.forEach(function (l) {
      l.style.opacity = '0';
      l.style.transform = 'translateY(12px)';
    });
    cta.classList.add('opacity-0', 'translate-y-2');
  }

  openBtn.addEventListener('click', openMenu);
  closeBtn.addEventListener('click', closeMenu);
  overlay.addEventListener('click', closeMenu);
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeMenu();
  });

  /* ------------------------- MARQUEE ENGINE ------------------------- */
  var track = document.getElementById('track');
  var SPEED = 0.8;          // px per frame, auto-scroll left
  var offset = 0;
  var halfWidth = 0;

  var dragging = false;
  var pointerId = null;
  var lastX = 0;
  var lastT = 0;
  var velocity = 0;         // px per frame, carried after release

  function measure() { halfWidth = track.scrollWidth / 2; }
  window.addEventListener('resize', measure);
  window.addEventListener('load', measure);
  measure();

  function wrap() {
    if (halfWidth <= 0) return;
    if (offset <= -halfWidth) offset += halfWidth;
    if (offset > 0) offset -= halfWidth;
  }

  function frame() {
    if (dragging) {
      // position follows the pointer; handled in pointermove
    } else if (Math.abs(velocity) >= 0.1) {
      offset += velocity;
      velocity *= 0.95;     // momentum decay
    } else {
      velocity = 0;
      offset -= SPEED;      // resume auto-scroll
    }
    wrap();
    track.style.transform = 'translate3d(' + offset + 'px,0,0)';
    requestAnimationFrame(frame);
  }
  requestAnimationFrame(frame);

  track.addEventListener('pointerdown', function (e) {
    dragging = true;
    pointerId = e.pointerId;
    lastX = e.clientX;
    lastT = e.timeStamp;
    velocity = 0;
    track.classList.remove('cursor-grab');
    track.classList.add('cursor-grabbing');
    if (track.setPointerCapture) track.setPointerCapture(pointerId);
  });

  track.addEventListener('pointermove', function (e) {
    if (!dragging) return;
    var dx = e.clientX - lastX;
    var dt = e.timeStamp - lastT;
    offset += dx;
    if (dt > 0) velocity = (dx / dt) * 16;   // normalise to ~1 frame (16ms)
    lastX = e.clientX;
    lastT = e.timeStamp;
    wrap();
    track.style.transform = 'translate3d(' + offset + 'px,0,0)';
  });

  function endDrag(e) {
    if (!dragging) return;
    dragging = false;
    track.classList.add('cursor-grab');
    track.classList.remove('cursor-grabbing');
    if (pointerId !== null && track.releasePointerCapture) {
      try { track.releasePointerCapture(pointerId); } catch (err) {}
    }
    pointerId = null;
  }
  track.addEventListener('pointerup', endDrag);
  track.addEventListener('pointercancel', endDrag);
  track.addEventListener('lostpointercapture', endDrag);
})();
</script>
</body>
</html>
