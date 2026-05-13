<?php
// ============================================================
// File: blog-detail.php
// Purpose: Full blog post detail page
// ============================================================

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: ' . SITE_URL);
    exit;
}

// ── Fetch blog post ──
$stmt = $conn->prepare(
    "SELECT b.id, b.title, b.short_description, b.full_content,
            b.image, b.created_at, c.name AS category, c.id AS cat_id
     FROM blogs b
     JOIN categories c ON b.category_id = c.id
     WHERE b.id = ? LIMIT 1"
);
$stmt->bind_param('i', $id);
$stmt->execute();
$blog = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$blog) {
    header('Location: ' . SITE_URL);
    exit;
}

// ── Related posts (same category, exclude current) ──
$relStmt = $conn->prepare(
    "SELECT b.id, b.title, b.image, b.created_at
     FROM blogs b
     WHERE b.category_id = ? AND b.id != ?
     ORDER BY b.created_at DESC LIMIT 3"
);
$relStmt->bind_param('ii', $blog['cat_id'], $id);
$relStmt->execute();
$related = $relStmt->get_result();
$relStmt->close();

$pageTitle = e($blog['title']) . ' — ' . SITE_NAME;
$metaDesc  = e(truncate($blog['short_description'], 160));
$categories = getCategories($conn);

require_once __DIR__ . '/includes/header.php';
?>

<!-- ── Breadcrumb ── -->
<div class="breadcrumb-bar">
  <div class="container">
    <nav class="breadcrumb">
      <a href="<?= SITE_URL ?>">Home</a>
      <i class="fa-solid fa-chevron-right"></i>
      <a href="<?= SITE_URL ?>?cat=<?= $blog['cat_id'] ?>"><?= e($blog['category']) ?></a>
      <i class="fa-solid fa-chevron-right"></i>
      <span><?= e(truncate($blog['title'], 50)) ?></span>
    </nav>
  </div>
</div>

<!-- ── Blog Detail ── -->
<div class="container detail-layout">

  <!-- ── Main Article ── -->
  <article class="detail-article">

    <!-- Category Badge + Title -->
    <span class="detail-cat"><?= e($blog['category']) ?></span>
    <h1 class="detail-title"><?= e($blog['title']) ?></h1>

    <!-- Meta -->
    <div class="detail-meta">
      <span><i class="fa-regular fa-calendar"></i> <?= formatDate($blog['created_at']) ?></span>
      <span><i class="fa-solid fa-tag"></i> <?= e($blog['category']) ?></span>
    </div>

    <!-- Featured Image -->
    <?php if ($blog['image']): ?>
      <div class="detail-img-wrap">
        <img src="<?= blogImage($blog['image']) ?>"
             alt="<?= e($blog['title']) ?>"
             class="detail-img"/>
      </div>
    <?php endif; ?>

    <!-- Short Description -->
    <p class="detail-short-desc"><?= e($blog['short_description']) ?></p>

    <!-- Full Content (rendered HTML from CKEditor) -->
    <div class="detail-content ck-content">
      <?= $blog['full_content'] ?>
    </div>

    <!-- Share -->
    <div class="share-bar">
      <span>Share:</span>
      <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(SITE_URL . '/blog-detail.php?id=' . $id) ?>"
         target="_blank" class="share-btn facebook">
        <i class="fa-brands fa-facebook-f"></i>
      </a>
      <a href="https://twitter.com/intent/tweet?url=<?= urlencode(SITE_URL . '/blog-detail.php?id=' . $id) ?>&text=<?= urlencode($blog['title']) ?>"
         target="_blank" class="share-btn twitter">
        <i class="fa-brands fa-x-twitter"></i>
      </a>
      <a href="https://wa.me/?text=<?= urlencode($blog['title'] . ' ' . SITE_URL . '/blog-detail.php?id=' . $id) ?>"
         target="_blank" class="share-btn whatsapp">
        <i class="fa-brands fa-whatsapp"></i>
      </a>
    </div>

    <!-- Back Button -->
    <a href="<?= SITE_URL ?>" class="btn-back">
      <i class="fa-solid fa-arrow-left"></i> Back to Home
    </a>

  </article>

  <!-- ── Sidebar ── -->
  <aside class="sidebar">

    <div class="widget">
      <h3 class="widget-title"><i class="fa-solid fa-tags"></i> Categories</h3>
      <ul class="widget-cats">
        <?php foreach ($categories as $cat): ?>
          <li>
            <a href="<?= SITE_URL ?>?cat=<?= $cat['id'] ?>">
              <i class="fa-solid fa-chevron-right"></i> <?= e($cat['name']) ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <?php if ($related->num_rows > 0): ?>
    <div class="widget">
      <h3 class="widget-title"><i class="fa-solid fa-link"></i> Related Posts</h3>
      <?php while ($r = $related->fetch_assoc()): ?>
        <div class="recent-post">
          <img src="<?= blogImage($r['image']) ?>" alt="<?= e($r['title']) ?>"/>
          <div>
            <a href="<?= SITE_URL ?>/blog-detail.php?id=<?= $r['id'] ?>">
              <?= e(truncate($r['title'], 55)) ?>
            </a>
            <span><?= formatDate($r['created_at']) ?></span>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>

  </aside>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>