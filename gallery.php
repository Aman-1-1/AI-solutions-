<?php
/**
 * AI-Solutions — Gallery page
 */
require_once __DIR__ . '/config.php';

try {
    $db = getDB();
    $gallery = $db->query("SELECT * FROM gallery ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Failed to load gallery page: " . $e->getMessage());
    $gallery = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Gallery & Events — AI-Solutions</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body style="padding-top: 100px;">

<!-- ── Navbar ── -->
<nav class="navbar scrolled" id="navbar">
  <div class="container">
    <a href="index.php" class="nav-logo">AI<span>Solutions</span></a>
    <div class="nav-links" id="navLinks">
      <a href="index.php#services">Services</a>
      <a href="index.php#projects">Projects</a>
      <a href="index.php#reviews">Reviews</a>
      <a href="blog.php">Blog</a>
      <a href="gallery.php" class="active">Gallery</a>
      <a href="index.php#events">Events</a>
      <a href="index.php#contact">Contact</a>
      <?php if (isAdmin()): ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php" class="nav-cta">Sign Out</a>
      <?php elseif (isLoggedIn()): ?>
        <a href="user_dashboard.php">My Account</a>
        <a href="logout.php" class="nav-cta">Sign Out</a>
      <?php else: ?>
        <a href="login.php">Sign In</a>
        <a href="register.php" class="nav-cta">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<main class="container section-pad">
  
  <div style="margin-bottom: 56px; text-align: center;" class="reveal visible">
    <span class="overline">Team &amp; Events</span>
    <h1 style="font-size: clamp(2rem, 5vw, 3.2rem); font-weight: 800; letter-spacing: -.03em; margin-top: 8px; margin-bottom: 16px;">Photo Gallery</h1>
    <p style="color: var(--gray-2); font-size: 1.05rem; max-width: 600px; margin: 0 auto; line-height: 1.7;">
      Check out snapshots from our developer summits, hackathons, team workshops, and company gatherings.
    </p>
  </div>

  <div class="gallery-grid">
    <?php if (!empty($gallery)): ?>
      <?php
        $gcolors = [
          'purple' => ['bg'=>'rgba(91,79,233,0.15)', 'color'=>'var(--indigo-2)'],
          'yellow' => ['bg'=>'rgba(251,191,36,0.12)', 'color'=>'#FCD34D'],
          'green'  => ['bg'=>'rgba(16,185,129,0.12)', 'color'=>'#6EE7B7'],
          'red'    => ['bg'=>'rgba(239,68,68,0.1)',   'color'=>'#FCA5A5'],
        ];
      ?>
      <?php foreach ($gallery as $i => $item): ?>
        <?php $c = $gcolors[$item['color_theme']] ?? $gcolors['purple']; ?>
        <div class="gallery-card reveal visible" style="transition-delay: <?= ($i % 4) * 0.1 ?>s;">
          <div class="gallery-thumb" style="background:<?= $c['bg'] ?>; color:<?= $c['color'] ?>;">
            <?php if (preg_match('/\.(jpeg|jpg|png|gif|webp|svg)$/i', $item['icon'])): ?>
              <img src="<?= e($item['icon']) ?>" alt="<?= e($item['title']) ?>" class="gallery-thumb-image">
            <?php else: ?>
              <span><?= e($item['icon']) ?></span>
              <span class="gallery-thumb-label"><?= e($item['title']) ?></span>
            <?php endif; ?>
          </div>
          <div class="gallery-desc">
            <strong style="display:block; color:var(--pearl); margin-bottom: 6px; font-size: .9rem;"><?= e($item['title']) ?></strong>
            <?= e($item['description']) ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div style="grid-column: 1 / -1; text-align: center; padding: 60px 24px; color: var(--gray);">
        <div style="font-size: 2.5rem; margin-bottom: 12px;">📸</div>
        <p style="font-weight: 600;">No gallery items added yet.</p>
      </div>
    <?php endif; ?>
  </div>

</main>

<footer class="footer">
  <div class="container">
    <div class="footer-inner">
      <span class="footer-copy">&copy; <?= date('Y') ?> AI-Solutions. All rights reserved.</span>
      <div class="footer-links">
        <a href="index.php">Home</a>
        <a href="blog.php">Blog</a>
        <a href="gallery.php">Gallery</a>
        <a href="index.php#contact">Contact</a>
      </div>
    </div>
  </div>
</footer>

</body>
</html>
