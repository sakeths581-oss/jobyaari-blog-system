<?php
// ============================================================
// File: index.php
// Purpose: Frontend homepage — blog listing with filters
// ============================================================

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = SITE_NAME . ' — Latest Jobs, Results & Admit Cards';
$metaDesc  = 'Find latest government jobs, admit cards, results, and more on JobYaari.';

// ── Read filters from URL ──
$catId  = (int)($_GET['cat']    ?? 0);
$date   = trim($_GET['date']    ?? '');
$search = trim($_GET['search']  ?? '');

// ── Get filtered blogs ──
$blogs = getBlogs($conn, $catId, $date, $search);

// ── Get categories for sidebar ──
$categories = getCategories($conn);

require_once __DIR__ . '/includes/header.php';
?>

<!-- ── Hero Banner ── -->
<section class="hero">
  <div class="container">
    <h1>Find Your Dream <span>Government Job</span></h1>
    <p>Latest jobs, admit cards, results — updated daily for you.</p>

    <!-- Search Bar -->
    <div class="search-bar">
      <input type="text" id="searchInput" placeholder="Search blogs, jobs, results..."
             value="<?= e($search) ?>"/>
      <button id="searchBtn"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
    </div>
  </div>
</section>

<!-- ── Main Content ── -->
<div class="container main-layout">

  <!-- ── Blog Grid ── -->
  <section class="blog-section">

    <!-- Filter Bar -->
    <div class="filter-bar">
      <div class="filter-left">
        <span class="filter-label"><i class="fa-solid fa-filter"></i> Filter:</span>

        <!-- Category Buttons -->
        <button class="filter-btn <?= $catId === 0 ? 'active' : '' ?>"
                data-cat="0">All</button>
        <?php foreach ($categories as $cat): ?>
          <button class="filter-btn <?= $catId === $cat['id'] ? 'active' : '' ?>"
                  data-cat="<?= $cat['id'] ?>">
            <?= e($cat['name']) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <!-- Date Filter -->
      <div class="filter-right">
        <label for="dateFilter"><i class="fa-solid fa-calendar"></i></label>
        <input type="date" id="dateFilter" class="date-input"
               value="<?= e($date) ?>"/>
        <button id="clearDate" title="Clear date"><i class="fa-solid fa-xmark"></i></button>
      </div>
    </div>

    <!-- Results Count -->
    <div class="results-info" id="resultsInfo">
      <?php
       $count = is_array($blogs) ? count($blogs) : ($blogs ? $blogs->num_rows : 0);
echo "<span>{$count} post" . ($count !== 1 ? 's' : '') . " found</span>";
      ?>
    </div>

   <!-- Blog Cards Grid -->
<div class="blog-grid" id="blogGrid">
  <?php if (!empty($blogs)): ?>
    <?php foreach ($blogs as $blog): ?>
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
    <?php endforeach; ?>
  <?php else: ?>
    <div class="no-posts">
      <i class="fa-solid fa-file-circle-xmark"></i>
      <p>No blogs found. Try a different search or filter.</p>
      <button id="resetFilters" class="btn-reset">Reset Filters</button>
    </div>
  <?php endif; ?>
</div>

  </section>

  <!-- ── Sidebar ── -->
  <aside class="sidebar">

    <!-- Category Widget -->
    <div class="widget">
      <h3 class="widget-title"><i class="fa-solid fa-tags"></i> Categories</h3>
      <ul class="widget-cats">
        <li>
          <a href="<?= SITE_URL ?>" class="<?= $catId === 0 ? 'active' : '' ?>">
            <i class="fa-solid fa-chevron-right"></i> All Posts
          </a>
        </li>
        <?php foreach ($categories as $cat): ?>
          <li>
            <a href="<?= SITE_URL ?>?cat=<?= $cat['id'] ?>"
               class="<?= $catId === $cat['id'] ? 'active' : '' ?>">
              <i class="fa-solid fa-chevron-right"></i> <?= e($cat['name']) ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- Recent Posts Widget -->
    <div class="widget">
      <h3 class="widget-title"><i class="fa-solid fa-clock-rotate-left"></i> Recent Posts</h3>
      <?php
        $recent = $conn->query(
            "SELECT b.id, b.title, b.image, b.created_at
             FROM blogs b ORDER BY b.created_at DESC LIMIT 5"
        );
        while ($r = $recent->fetch_assoc()):
      ?>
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

  </aside>

</div><!-- end .main-layout -->

<?php require_once __DIR__ . '/includes/footer.php'; ?>