<?php
/**
 * AI-Solutions — Blogs list page
 */
require_once __DIR__ . '/config.php';

try {
    $db = getDB();
    $blogs = $db->query("SELECT * FROM blogs ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Failed to load blogs page: " . $e->getMessage());
    $blogs = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Blog & Insights — AI-Solutions</title>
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
      <a href="blog.php" class="active">Blog</a>
      <a href="gallery.php">Gallery</a>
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
    <span class="overline">AI Insights &amp; Articles</span>
    <h1 style="font-size: clamp(2rem, 5vw, 3.2rem); font-weight: 800; letter-spacing: -.03em; margin-top: 8px; margin-bottom: 16px;">The AI-Solutions Blog</h1>
    <p style="color: var(--gray-2); font-size: 1.05rem; max-width: 600px; margin: 0 auto; line-height: 1.7;">
      Articles, guides, and updates from our development teams working on the frontier of AI integrations.
    </p>
  </div>

  <div class="blog-grid">
    <?php if (!empty($blogs)): ?>
      <?php foreach ($blogs as $i => $post): ?>
        <div class="blog-card reveal visible" style="transition-delay: <?= ($i % 3) * 0.1 ?>s;">
          <div class="blog-thumb"><?= e($post['icon']) ?></div>
          <div class="blog-body">
            <div>
              <div class="blog-cat"><?= e($post['category']) ?></div>
              <h3><?= e($post['title']) ?></h3>
              <p><?= e(mb_substr($post['content'], 0, 150)) ?>…</p>
            </div>
            <a href="blog_detail.php?id=<?= $post['id'] ?>" class="blog-link">Read full article →</a>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div style="grid-column: 1 / -1; text-align: center; padding: 60px 24px; color: var(--gray);">
        <div style="font-size: 2.5rem; margin-bottom: 12px;">✍️</div>
        <p style="font-weight: 600;">No articles posted yet.</p>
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
