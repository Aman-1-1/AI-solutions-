<?php
/**
 * AI-Solutions — Homepage (Redesigned)
 */
require_once __DIR__ . '/config.php';
$flash = getFlash();

try {
    $db = getDB();
    $blogs = $db->query("SELECT * FROM blogs ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    $gallery = $db->query("SELECT * FROM gallery ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Failed to load home data: " . $e->getMessage());
    $blogs = [];
    $gallery = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="description" content="AI-Solutions — AI Virtual Assistants, Software Development, Prototyping, and Consulting for modern businesses.">
  <title>AI-Solutions — Intelligent Systems for Growing Teams</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ── Navbar ── -->
<nav class="navbar" id="navbar">
  <div class="container">
    <a href="index.php" class="nav-logo">AI<span>Solutions</span></a>
    <div class="nav-links" id="navLinks">
      <a href="#services">Services</a>
      <a href="#projects">Projects</a>
      <a href="#reviews">Reviews</a>
      <a href="blog.php">Blog</a>
      <a href="gallery.php">Gallery</a>
      <a href="#events">Events</a>
      <a href="#contact">Contact</a>
      <?php if (isAdmin()): ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php" class="nav-cta">Sign Out</a>
      <?php elseif (isUser()): ?>
        <a href="user_dashboard.php">My Account</a>
        <a href="logout.php" class="nav-cta">Sign Out</a>
      <?php else: ?>
        <a href="login.php">Sign In</a>
        <a href="register.php" class="nav-cta">Register</a>
      <?php endif; ?>
    </div>
    <button class="hamburger" id="hamburger" aria-label="Toggle menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<!-- ── Hero ── -->
<section class="hero" id="home">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="container">
    <div class="hero-label"><span class="pulse"></span> Now Accepting New Clients</div>
    <h1>
      Systems that think.<br>
      <span class="accent">Software that ships.</span>
    </h1>
    <p class="hero-sub">We build AI assistants, custom platforms, and intelligent tools that let your team move faster and operate smarter.</p>
    <div class="hero-btns">
      <a href="#contact" class="btn btn-primary">Start a Project →</a>
      <a href="#services" class="btn btn-outline">Explore Services</a>
    </div>
  </div>
  <!-- Floating info cards -->
  <div class="hero-float" id="heroFloat">
    <div class="float-card">
      <div class="fc-label">Tickets Automated</div>
      <div class="fc-value">85%</div>
      <div class="fc-sub">↑ via AI Assistant</div>
      <div class="bar"><div class="bar-fill" id="bar1" style="width:85%"></div></div>
    </div>
    <div class="float-card">
      <div class="fc-label">Fuel Cost Reduction</div>
      <div class="fc-value">22%</div>
      <div class="fc-sub">Supply Chain Project</div>
      <div class="bar"><div class="bar-fill" id="bar2" style="width:22%"></div></div>
    </div>
    <div class="float-card">
      <div class="fc-label">Audit Hours Saved</div>
      <div class="fc-value">100s</div>
      <div class="fc-sub">Monthly — Finance Client</div>
    </div>
  </div>
</section>

<!-- ── Stats ── -->
<section class="stats-strip">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-item reveal">
        <h3><span class="count-up" data-target="50">0</span><span>+</span></h3>
        <p>Projects Delivered</p>
      </div>
      <div class="stat-item reveal delay-1">
        <h3><span class="count-up" data-target="30">0</span><span>+</span></h3>
        <p>Happy Clients</p>
      </div>
      <div class="stat-item reveal delay-2">
        <h3><span class="count-up" data-target="99">0</span><span>%</span></h3>
        <p>Uptime Guarantee</p>
      </div>
      <div class="stat-item reveal delay-3">
        <h3><span class="count-up" data-target="24">0</span><span>h</span></h3>
        <p>Support Response</p>
      </div>
    </div>
  </div>
</section>

<!-- ── Services ── -->
<section class="services-section section-pad" id="services">
  <div class="container">
    <div class="section-header-wrap">
      <div class="reveal-left">
        <p class="overline">Services</p>
        <h2>What we build for you</h2>
      </div>
      <p class="reveal-right" style="max-width:340px; color: var(--gray-2); font-size:.95rem; line-height:1.7;">
        From AI assistants to full production software — we handle the complex engineering so you can focus on your business.
      </p>
    </div>
    <div class="services-grid">
      <div class="service-card reveal delay-1">
        <div class="svc-icon">🤖</div>
        <h3>AI Virtual Assistant</h3>
        <p>Deploy smart chatbots and agents that answer questions, handle tasks, and serve customers around the clock.</p>
        <span class="svc-tag">NLP · LLM · Automation</span>
      </div>
      <div class="service-card reveal delay-2">
        <div class="svc-icon">💻</div>
        <h3>Software Development</h3>
        <p>Custom web apps, APIs, and backend systems built to scale. We design, develop, and deploy production-grade software tailored to your workflow.</p>
        <span class="svc-tag">Web · API · Backend</span>
      </div>
      <div class="service-card reveal delay-3">
        <div class="svc-icon">⚡</div>
        <h3>Rapid Prototyping</h3>
        <p>Turn a concept into a working prototype in days — test, iterate, and ship ideas before your competitors.</p>
        <span class="svc-tag">MVP · Fast Delivery</span>
      </div>
      <div class="service-card reveal delay-2">
        <div class="svc-content">
          <div class="svc-icon">🧩</div>
          <h3>Strategic Consulting</h3>
          <p>Get clear, practical guidance on AI strategy, tool selection, and architecture from engineers who've built it.</p>
        </div>
        <div class="svc-cta">
          <a href="#contact" class="btn btn-outline">Get Advice →</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── About ── -->
<section class="about-section section-pad" id="about">
  <div class="container">
    <div class="about-grid">
      <div class="about-visual reveal-left">
        <div class="about-visual-inner">
          <p class="overline">Our Stack</p>
          <h3 style="font-size:1.5rem; font-weight:700; margin-bottom:12px;">We build with production-grade tools</h3>
          <p style="color:var(--gray-2); font-size:.88rem; line-height:1.7; margin-bottom:20px;">Every system we deliver is designed to run reliably at scale — not just as a demo.</p>
          <div class="about-tag-list">
            <span class="about-tag">Python</span><span class="about-tag">Node.js</span>
            <span class="about-tag">PostgreSQL</span><span class="about-tag">OpenAI API</span>
            <span class="about-tag">Anthropic Claude</span><span class="about-tag">LangChain</span>
            <span class="about-tag">React</span><span class="about-tag">Docker</span>
            <span class="about-tag">AWS</span><span class="about-tag">PHP</span>
          </div>
          <div style="margin-top:28px; padding:20px; background:rgba(0,212,255,0.06); border:1px solid rgba(0,212,255,0.15); border-radius:10px;">
            <p style="font-size:.82rem; color:var(--cyan); font-weight:600; margin-bottom:4px;">✦ Remote-first team</p>
            <p style="font-size:.82rem; color:var(--gray-2);">Serving clients globally with async-friendly collaboration and fast delivery cycles.</p>
          </div>
        </div>
      </div>
      <div class="about-content reveal-right">
        <p class="overline">About</p>
        <h2>Built by engineers,<br>for business outcomes</h2>
        <p>AI-Solutions is a team of software engineers and AI specialists focused on building practical, reliable systems. We don't sell buzzwords — we build tools that actually work and save your team real time.</p>
        <p>Every project starts with understanding your actual bottleneck — then we design and build the simplest system that solves it well.</p>
        <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:28px;">
          <a href="#contact" class="btn btn-primary">Work With Us</a>
          <a href="#services" class="btn btn-outline">See Services</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── Projects ── -->
<section class="projects-section section-pad" id="projects">
  <div class="container">
    <div class="section-header-wrap">
      <div class="reveal">
        <p class="overline">Past Work</p>
        <h2>Projects & outcomes</h2>
      </div>
      <p class="reveal" style="color:var(--gray-2); font-size:.95rem; line-height:1.7; max-width:340px;">Real systems we've shipped across logistics, finance, and retail.</p>
    </div>
    <div class="projects-stack">
      <div class="project-row reveal delay-1">
        <div class="project-num">01</div>
        <div class="project-info">
          <div class="pi-tag">Logistics</div>
          <h3>Supply Chain Optimizer</h3>
          <p>A routing agent for a logistics company that intelligently schedules distribution routes in real time.</p>
        </div>
        <div class="project-metric">
          <div class="pm-val">22%</div>
          <div class="pm-label">Fuel saved</div>
        </div>
      </div>
      <div class="project-row reveal delay-2">
        <div class="project-num">02</div>
        <div class="project-info">
          <div class="pi-tag">Finance</div>
          <h3>Compliance Search Engine</h3>
          <p>A semantic search system that automatically analyzes financial compliance logs and surfaces relevant records instantly.</p>
        </div>
        <div class="project-metric">
          <div class="pm-val">100s</div>
          <div class="pm-label">Hours/month saved</div>
        </div>
      </div>
      <div class="project-row reveal delay-3">
        <div class="project-num">03</div>
        <div class="project-info">
          <div class="pi-tag">Retail</div>
          <h3>Customer Support Assistant</h3>
          <p>A virtual assistant that handles the majority of support requests automatically, reducing staff workload dramatically.</p>
        </div>
        <div class="project-metric">
          <div class="pm-val">85%</div>
          <div class="pm-label">Tickets automated</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── Reviews ── -->
<section class="reviews-section section-pad" id="reviews">
  <div class="container">
    <div class="section-header-wrap">
      <div class="reveal">
        <p class="overline">Testimonials</p>
        <h2>What clients say</h2>
      </div>
    </div>
    <div class="reviews-grid">
      <div class="review-card reveal delay-1">
        <div class="stars">★★★★★</div>
        <p class="review-text">"AI-Solutions delivered our prototype in under two weeks. Clean code, clear communication, and it worked on day one. The team understood our requirements better than any agency we'd worked with before."</p>
        <div class="reviewer">
          <div class="reviewer-avatar">SJ</div>
          <div>
            <div class="reviewer-name">Sarah Jenkins</div>
            <div class="reviewer-role">CTO, NexaFlow</div>
          </div>
        </div>
      </div>
      <div class="review-card reveal delay-2">
        <div class="stars">★★★★★</div>
        <p class="review-text">"The custom search system they built lets our team query thousands of records instantly. It changed how we do compliance entirely."</p>
        <div class="reviewer">
          <div class="reviewer-avatar">MV</div>
          <div>
            <div class="reviewer-name">Marcus Vance</div>
            <div class="reviewer-role">VP of Operations, Global Logistics</div>
          </div>
        </div>
      </div>
      <div class="review-card reveal delay-3">
        <div class="stars">★★★★★</div>
        <p class="review-text">"The virtual assistant handles 85% of our tickets. Our support team can finally focus on real issues that need human attention."</p>
        <div class="reviewer">
          <div class="reviewer-avatar">ER</div>
          <div>
            <div class="reviewer-name">Elena Rostova</div>
            <div class="reviewer-role">Director of Tech, FinCore</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── Blog ── -->
<section class="blog-section section-pad" id="blog">
  <div class="container">
    <div class="section-header-wrap">
      <div class="reveal">
        <p class="overline">Blog</p>
        <h2>AI insights & articles</h2>
      </div>
      <a href="blog.php" class="btn btn-outline reveal">All Articles →</a>
    </div>
    <div class="blog-grid">
      <?php if (!empty($blogs)): ?>
        <?php foreach (array_slice($blogs, 0, 3) as $i => $post): ?>
          <div class="blog-card reveal delay-<?= $i + 1 ?>">
            <div class="blog-thumb"><?= e($post['icon']) ?></div>
            <div class="blog-body">
              <div class="blog-cat"><?= e($post['category']) ?></div>
              <h3><?= e($post['title']) ?></h3>
              <p><?= e(mb_substr($post['content'], 0, 120)) ?>…</p>
              <a href="blog_detail.php?id=<?= $post['id'] ?>" class="blog-link">Read article →</a>
            </div>
          </div>
        <?php endforeach; ?>
        <div style="grid-column: 1/-1; text-align: center; margin-top: 40px;" class="reveal">
          <a href="blog.php" class="btn btn-outline">See More Articles →</a>
        </div>
      <?php else: ?>
        <div style="grid-column:1/-1; text-align:center; padding:60px 0; color:var(--gray);">
          <div style="font-size:2rem; margin-bottom:12px;">✍️</div>
          <p>No articles yet — check back soon.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ── Gallery ── -->
<section class="gallery-section section-pad" id="gallery">
  <div class="container">
    <div class="section-header-wrap">
      <div class="reveal">
        <p class="overline">Gallery</p>
        <h2>Team & events</h2>
      </div>
      <a href="gallery.php" class="btn btn-outline reveal">Full Gallery →</a>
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
        <?php foreach (array_slice($gallery, 0, 4) as $i => $item): ?>
          <?php $c = $gcolors[$item['color_theme']] ?? $gcolors['purple']; ?>
          <div class="gallery-card reveal delay-<?= $i + 1 ?>">
            <div class="gallery-thumb" style="background:<?= $c['bg'] ?>; color:<?= $c['color'] ?>;">
              <?php if (preg_match('/\.(jpeg|jpg|png|gif|webp|svg)$/i', $item['icon'])): ?>
                <img src="<?= e($item['icon']) ?>" alt="<?= e($item['title']) ?>" class="gallery-thumb-image">
              <?php else: ?>
                <span><?= e($item['icon']) ?></span>
                <span class="gallery-thumb-label"><?= e($item['title']) ?></span>
              <?php endif; ?>
            </div>
            <div class="gallery-desc"><?= e($item['description']) ?></div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div style="grid-column:1/-1; text-align:center; padding:60px 0; color:var(--gray);">
          <p>No gallery items yet.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ── Events ── -->
<section class="events-section section-pad" id="events">
  <div class="container">
    <div class="section-header-wrap">
      <div class="reveal">
        <p class="overline">Events</p>
        <h2>Upcoming sessions</h2>
      </div>
      <p class="reveal" style="color:var(--gray-2); font-size:.95rem; line-height:1.7; max-width:340px;">Join our live workshops and webinars to see how AI can work for your team.</p>
    </div>
    <div class="events-grid">
      <div class="event-card reveal delay-1">
        <div class="event-date">
          <div class="ed-month">June</div>
          <div class="ed-day">15</div>
        </div>
        <div class="event-info">
          <h3>AI Prototyping Masterclass</h3>
          <p>A hands-on live session where we build a working AI agent workflow from scratch together — step by step.</p>
        </div>
      </div>
      <div class="event-card reveal delay-2">
        <div class="event-date">
          <div class="ed-month">July</div>
          <div class="ed-day">12</div>
        </div>
        <div class="event-info">
          <h3>LLM Fine-Tuning Seminar</h3>
          <p>Expert-guided seminar covering domain-specific model fine-tuning and secure offline deployment strategies.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── Contact ── -->
<section class="contact-section section-pad" id="contact">
  <div class="container">
    <div class="contact-grid">
      <div class="contact-left reveal-left">
        <p class="overline">Contact</p>
        <h2>Let's build something together</h2>
        <p>Tell us about your project. We read every submission and respond within 24 hours.</p>
        <div class="contact-detail">
          <div class="cd-icon">📧</div>
          <span class="cd-text">hello@ai-solutions.io</span>
        </div>
        <div class="contact-detail">
          <div class="cd-icon">🌐</div>
          <span class="cd-text">Remote — Serving globally</span>
        </div>
        <div class="contact-detail">
          <div class="cd-icon">🕐</div>
          <span class="cd-text">Response within 24 hours</span>
        </div>
        <?php if (!isLoggedIn()): ?>
          <div style="margin-top:28px; padding:20px; background:rgba(91,79,233,0.08); border:1px solid rgba(91,79,233,0.2); border-radius:var(--r);">
            <p style="font-size:.85rem; color:var(--indigo-2); font-weight:600; margin-bottom:8px;">🔒 Sign in to submit a request</p>
            <p style="font-size:.82rem; color:var(--gray-2); margin-bottom:16px;">You need a free account to send inquiries — it takes under a minute.</p>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
              <a href="login.php" class="btn btn-primary btn-sm">Sign In</a>
              <a href="register.php" class="btn btn-outline btn-sm">Create Account</a>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <div class="contact-right reveal-right">
        <?php if (isLoggedIn()): ?>
          <h3>Send a Request</h3>
          <?php if ($flash): ?>
            <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
          <?php endif; ?>
          <form action="submit_inquiry.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <div class="form-row">
              <div class="form-group">
                <label for="name">Name *</label>
                <input type="text" id="name" name="name" placeholder="Jane Doe" value="<?= e($_SESSION['username']) ?>" required>
              </div>
              <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" placeholder="jane@company.com" required>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" placeholder="+1 (555) 0199">
              </div>
              <div class="form-group">
                <label for="company">Company</label>
                <input type="text" id="company" name="company" placeholder="Your Company">
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label for="country">Country</label>
                <input type="text" id="country" name="country" placeholder="United States">
              </div>
              <div class="form-group">
                <label for="job_title">Job Title *</label>
                <input type="text" id="job_title" name="job_title" placeholder="Product Manager" required>
              </div>
            </div>
            <div class="form-group">
              <label for="details">Project Details *</label>
              <textarea id="details" name="details" placeholder="Describe what you need help with, your timeline, and any specific requirements…" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Send Request →</button>
          </form>
        <?php else: ?>
          <div class="signin-prompt">
            <div class="sp-icon">🔒</div>
            <h3>Sign in to submit</h3>
            <p>Only registered users can submit inquiry requests. Create a free account to get started — it takes under a minute.</p>
            <div class="btn-row">
              <a href="login.php" class="btn btn-primary">Sign In</a>
              <a href="register.php" class="btn btn-outline">Create Account</a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- ── Footer ── -->
<footer class="footer">
  <div class="container">
    <div class="footer-inner">
      <span class="footer-copy">&copy; <?= date('Y') ?> AI-Solutions. All rights reserved.</span>
      <div class="footer-links">
        <a href="login.php">Sign In</a>
        <a href="register.php">Register</a>
        <a href="#services">Services</a>
        <a href="#contact">Contact</a>
      </div>
    </div>
  </div>
</footer>

<!-- ── Chatbot ── -->
<button class="chat-toggle" id="chatToggle" aria-label="Toggle chat">
  <svg class="icon-chat" viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H5.17L4 17.17V4h16v12z"/></svg>
  <svg class="icon-close" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
</button>

<div class="chatbox" id="chatbox">
  <div class="chatbox-header">
    <div class="chat-avatar">AI</div>
    <div>
      <div class="ch-name">AI Assistant</div>
      <div class="ch-status">Online</div>
    </div>
  </div>
  <div class="chatbox-messages" id="chatMessages">
    <div class="msg bot">Hi 👋 Ask me anything about our services, pricing, or how we can help your team.</div>
  </div>
  <div class="chatbox-input">
    <input type="text" id="chatInput" placeholder="Message…" autocomplete="off">
    <button id="chatSend" aria-label="Send">
      <svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
    </button>
  </div>
</div>

<script>
// ── Navbar scroll ──
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 50);
});

// ── Hamburger ──
const hamburger = document.getElementById('hamburger');
const navLinks  = document.getElementById('navLinks');
hamburger.addEventListener('click', () => {
  navLinks.classList.toggle('open');
});
navLinks.querySelectorAll('a').forEach(a => {
  a.addEventListener('click', () => navLinks.classList.remove('open'));
});

// ── Scroll reveal ──
const reveals = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add('visible');
      observer.unobserve(e.target);
    }
  });
}, { threshold: 0.12 });
reveals.forEach(el => observer.observe(el));

// ── Count-up animation ──
const counters = document.querySelectorAll('.count-up');
const countObs = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      const el = e.target;
      const target = parseInt(el.dataset.target, 10);
      const duration = 1400;
      const step = target / (duration / 16);
      let current = 0;
      const timer = setInterval(() => {
        current = Math.min(current + step, target);
        el.textContent = Math.floor(current);
        if (current >= target) clearInterval(timer);
      }, 16);
      countObs.unobserve(el);
    }
  });
}, { threshold: 0.5 });
counters.forEach(c => countObs.observe(c));

// ── Chatbot ──
const chatToggle   = document.getElementById('chatToggle');
const chatbox      = document.getElementById('chatbox');
const chatMessages = document.getElementById('chatMessages');
const chatInput    = document.getElementById('chatInput');
const chatSend     = document.getElementById('chatSend');

chatToggle.addEventListener('click', () => {
  chatbox.classList.toggle('open');
  chatToggle.classList.toggle('open');
});

function appendMsg(text, sender) {
  const div = document.createElement('div');
  div.className = 'msg ' + sender;
  div.textContent = text;
  chatMessages.appendChild(div);
  chatMessages.scrollTop = chatMessages.scrollHeight;
}

async function sendMessage() {
  const text = chatInput.value.trim();
  if (!text) return;
  appendMsg(text, 'user');
  chatInput.value = '';
  try {
    const res  = await fetch('chat_handler.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ message: text })
    });
    const data = await res.json();
    appendMsg(data.reply || 'Sorry, I could not process that.', 'bot');
  } catch {
    appendMsg('Connection error. Please try again.', 'bot');
  }
}

chatSend.addEventListener('click', sendMessage);
chatInput.addEventListener('keydown', e => { if (e.key === 'Enter') sendMessage(); });
</script>
</body>
</html>
