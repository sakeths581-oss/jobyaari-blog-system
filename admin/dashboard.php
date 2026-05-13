<?php
// ============================================================
// File: admin/dashboard.php
// Purpose: Admin dashboard — show stats + all blogs table
// ============================================================

require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Dashboard';

// ── Fetch counts ──
$totalBlogs = $conn->query("SELECT COUNT(*) AS cnt FROM blogs")->fetch_assoc()['cnt'];
$totalCats  = $conn->query("SELECT COUNT(*) AS cnt FROM categories")->fetch_assoc()['cnt'];

// ── Recent 5 blogs ──
$recentBlogs = $conn->query(
    "SELECT b.id, b.title, b.image, b.created_at, c.name AS category
     FROM blogs b
     JOIN categories c ON b.category_id = c.id
     ORDER BY b.created_at DESC
     LIMIT 5"
);

// ── All blogs for table ──
$allBlogs = $conn->query(
    "SELECT b.id, b.title, b.image, b.created_at, c.name AS category
     FROM blogs b
     JOIN categories c ON b.category_id = c.id
     ORDER BY b.created_at DESC"
);

require_once __DIR__ . '/includes/header.php';
?>

<!-- ── Page Header ── -->
<div class="page-header">
  <div>
    <h1 class="page-title"><i class="fa-solid fa-gauge"></i> Dashboard</h1>
    <p class="page-sub">Welcome back, <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?>!</p>
  <a href="<?= SITE_URL ?>/admin/add-blog.php" class="btn btn-primary">
    <i class="fa-solid fa-plus"></i> Add New Blog
  </a>
</div>

<!-- ── Stat Cards ── -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon blue"><i class="fa-solid fa-newspaper"></i></div>
    <div class="stat-info">
      <span class="stat-number"><?= $totalBlogs ?></span>
      <span class="stat-label">Total Blogs</span>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon green"><i class="fa-solid fa-tags"></i></div>
    <div class="stat-info">
      <span class="stat-number"><?= $totalCats ?></span>
      <span class="stat-label">Categories</span>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon orange"><i class="fa-solid fa-eye"></i></div>
    <div class="stat-info">
      <span class="stat-number">—</span>
      <span class="stat-label">Total Views</span>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon purple"><i class="fa-solid fa-calendar-check"></i></div>
    <div class="stat-info">
      <span class="stat-number"><?= date('d M') ?></span>
      <span class="stat-label">Today</span>
    </div>
  </div>
</div>

<!-- ── All Blogs Table ── -->
<div class="card">
  <div class="card-header">
    <h2><i class="fa-solid fa-list"></i> All Blogs</h2>
  </div>
  <div class="card-body">
    <?php if ($allBlogs->num_rows === 0): ?>
      <p class="empty-msg">No blogs found. <a href="add-blog.php">Add your first blog →</a></p>
    <?php else: ?>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Image</th>
            <th>Title</th>
            <th>Category</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; while ($blog = $allBlogs->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td>
              <?php if ($blog['image']): ?>
                <img src="<?= UPLOAD_URL . htmlspecialchars($blog['image']) ?>"
                     alt="thumb" class="table-thumb"/>
              <?php else: ?>
                <div class="no-thumb"><i class="fa-solid fa-image"></i></div>
              <?php endif; ?>
            </td>
            <td class="blog-title-cell"><?= htmlspecialchars($blog['title']) ?></td>
            <td><span class="badge"><?= htmlspecialchars($blog['category']) ?></span></td>
            <td><?= date('d M Y', strtotime($blog['created_at'])) ?></td>
            <td class="action-btns">
              <a href="<?= SITE_URL ?>/blog-detail.php?id=<?= $blog['id'] ?>"
                 target="_blank" class="btn btn-sm btn-view" title="View">
                <i class="fa-solid fa-eye"></i>
              </a>
              <a href="edit-blog.php?id=<?= $blog['id'] ?>"
                 class="btn btn-sm btn-edit" title="Edit">
                <i class="fa-solid fa-pen-to-square"></i>
              </a>
              <a href="delete-blog.php?id=<?= $blog['id'] ?>"
                 class="btn btn-sm btn-delete"
                 title="Delete"
                 onclick="return confirm('Are you sure you want to delete this blog?')">
                <i class="fa-solid fa-trash"></i>
              </a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>