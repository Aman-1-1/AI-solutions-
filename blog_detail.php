<?php
/**
 * AI-Solutions — Blog Detail Page
 */
require_once __DIR__ . '/config.php';

$id = (int)($_GET['id'] ?? 0);
$post = null;

if ($id > 0) {
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM blogs WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Failed to load blog detail page: " . $e->getMessage());
    }
}

if (!$post) {
    setFlash('error', 'Article not found.');
    redirect('blog.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= e($post['title']) ?> — AI-Solutions</title>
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

<main class="container section-pad" style="max-width: 800px;">
  
  <div style="margin-bottom: 24px;">
    <a href="blog.php" style="color: var(--cyan); font-weight: 600; text-decoration: none; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 6px;">← Back to Blog</a>
  </div>

  <article class="card" style="padding: 48px; border-color: var(--border-2);">
    <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 32px; border-bottom: 1px solid var(--border); padding-bottom: 24px;">
      <span style="font-size: 2.2rem; background: rgba(255,255,255,0.05); padding: 8px 16px; border-radius: var(--r-sm); border: 1px solid var(--border-2);"><?= e($post['icon']) ?></span>
      <div>
        <span class="status-badge status-purple" style="font-size: 0.72rem; text-transform: uppercase; font-weight: 700; background: rgba(91,79,233,0.12); color: var(--indigo-2); border-color: rgba(91,79,233,0.25);"><?= e($post['category']) ?></span>
        <div style="font-size: 0.82rem; color: var(--gray); margin-top: 6px;"><?= date('M d, Y', strtotime($post['created_at'])) ?> · Published by Administrator</div>
      </div>
    </div>

    <h1 style="font-size: clamp(1.8rem, 4vw, 2.5rem); font-weight: 800; margin-bottom: 24px; line-height: 1.2; letter-spacing: -.02em;"><?= e($post['title']) ?></h1>

    <div style="font-size: 1.02rem; color: var(--gray-2); line-height: 1.8; white-space: pre-wrap;">
      <?= e($post['content']) ?>
      
      <p style="margin-top: 32px; padding-top: 24px; border-top: 1px solid var(--border); font-size: .95rem; color: var(--gray);">
        At AI-Solutions, we design custom intelligence workflows tailored to business requirements. Feel free to contact our engineering team directly via the contact form on our website to discover how custom models can optimize your operations pipelines.
      </p>
    </div>
  </article>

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
