<?php
// ============================================================
// File: ajax/filter-blogs.php
// Purpose: Handle AJAX requests for filtering/searching blogs
//          Returns HTML blog cards — no page reload needed
// ============================================================

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Only allow AJAX POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

// ── Read and sanitize inputs ──
$catId  = (int)($_POST['cat']    ?? 0);
$date   = trim($_POST['date']    ?? '');
$search = trim($_POST['search']  ?? '');

// ── Validate date format ──
if (!empty($date) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    $date = '';
}

// ── Get filtered blogs ──
$blogs = getBlogs($conn, $catId, $date, $search);

// ── Build HTML response ──
if (!$blogs || $blogs->num_rows === 0):
?>
  <div class="no-posts">
    <i class="fa-solid fa-file-circle-xmark"></i>
    <p>No blogs found. Try a different search or filter.</p>
  </div>
<?php
else:
  while ($blog = $blogs->fetch_assoc()):
?>
  <article class="blog-card">
    <a href="<?= SITE_URL ?>/blog-detail.php?id=<?= $blog['id'] ?>" class="card-img-link">
      <img src="<?= blogImage($blog['image']) ?>"
           alt="<?= e($blog['title']) ?>"
           class="card-img"
           loading="lazy"/>
      <span class="card-cat"><?= e($blog['category']) ?></span>
    </a>
    <div class="card-body">
      <div class="card-meta">
        <span><i class="fa-regular fa-calendar"></i> <?= formatDate($blog['created_at']) ?></span>
      </div>
      <h2 class="card-title">
        <a href="<?= SITE_URL ?>/blog-detail.php?id=<?= $blog['id'] ?>">
          <?= e($blog['title']) ?>
        </a>
      </h2>
      <p class="card-excerpt"><?= e(truncate($blog['short_description'], 130)) ?></p>
      <a href="<?= SITE_URL ?>/blog-detail.php?id=<?= $blog['id'] ?>" class="read-more">
        Read More <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>
  </article>
<?php
  endwhile;
endif;
?>