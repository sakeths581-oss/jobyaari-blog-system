<?php
// ============================================================
// File: admin/edit-blog.php
// Purpose: Edit existing blog post
// ============================================================

require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Edit Blog';

$error   = '';
$success = '';

// ── Get blog ID from URL ──
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: dashboard.php');
    exit;
}

// ── Fetch existing blog data ──
$stmt = $conn->prepare(
    "SELECT id, title, short_description, full_content, category_id, image
     FROM blogs WHERE id = ? LIMIT 1"
);
$stmt->bind_param('i', $id);
$stmt->execute();
$blog = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$blog) {
    header('Location: dashboard.php');
    exit;
}

// ── Handle Form Submit ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title      = trim($_POST['title']       ?? '');
    $short_desc = trim($_POST['short_desc']  ?? '');
    $content    = $_POST['full_content']     ?? '';
    $cat_id     = (int)($_POST['category_id']?? 0);
    $imageName  = $blog['image'];  // Keep old image by default

    if (empty($title) || empty($short_desc) || empty($content) || $cat_id === 0) {
        $error = 'All fields are required.';

    } else {

        // ── Handle new image upload ──
        if (!empty($_FILES['image']['name'])) {

            $file     = $_FILES['image'];
            $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $mimeType = mime_content_type($file['tmp_name']);

            if ($file['size'] > MAX_FILE_SIZE) {
                $error = 'Image must be under 2MB.';
            } elseif (!in_array($mimeType, ALLOWED_TYPES) || !in_array($ext, ALLOWED_EXTS)) {
                $error = 'Only JPG, PNG, WEBP, GIF images are allowed.';
            } else {
                $newImageName = uniqid('blog_', true) . '.' . $ext;
                $destPath     = UPLOAD_DIR . $newImageName;

                if (move_uploaded_file($file['tmp_name'], $destPath)) {
                    // Delete old image from server
                    if ($blog['image'] && file_exists(UPLOAD_DIR . $blog['image'])) {
                        unlink(UPLOAD_DIR . $blog['image']);
                    }
                    $imageName = $newImageName;
                } else {
                    $error = 'Image upload failed. Check folder permissions.';
                }
            }
        }

        // ── Update DB ──
        if (empty($error)) {
            $stmt = $conn->prepare(
                "UPDATE blogs
                 SET title=?, short_description=?, full_content=?, category_id=?, image=?
                 WHERE id=?"
            );
            $stmt->bind_param('sssdsi', $title, $short_desc, $content, $cat_id, $imageName, $id);

            if ($stmt->execute()) {
                $success = 'Blog updated successfully!';
                // Refresh blog data
                $blog['title']            = $title;
                $blog['short_description']= $short_desc;
                $blog['full_content']     = $content;
                $blog['category_id']      = $cat_id;
                $blog['image']            = $imageName;
            } else {
                $error = 'Database error: ' . $stmt->error;
            }
            $stmt->close();
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title"><i class="fa-solid fa-pen-to-square"></i> Edit Blog</h1>
    <p class="page-sub">Update the blog post details below</p>
  </div>
  <a href="dashboard.php" class="btn btn-secondary">
    <i class="fa-solid fa-arrow-left"></i> Back
  </a>
</div>

<?php if ($error): ?>
  <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($success): ?>
  <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="POST" action="edit-blog.php?id=<?= $id ?>" enctype="multipart/form-data">

      <div class="form-group">
        <label for="title">Blog Title <span class="required">*</span></label>
        <input type="text" id="title" name="title" class="form-control"
               value="<?= htmlspecialchars($blog['title']) ?>" required/>
      </div>

      <div class="form-group">
        <label for="short_desc">Short Description <span class="required">*</span></label>
        <textarea id="short_desc" name="short_desc" class="form-control"
                  rows="3" required><?= htmlspecialchars($blog['short_description']) ?></textarea>
      </div>

      <div class="form-group">
        <label for="full_content">Full Content <span class="required">*</span></label>
        <textarea id="full_content" name="full_content"
                  class="form-control" rows="10"><?= htmlspecialchars($blog['full_content']) ?></textarea>
      </div>

      <div class="form-row">

        <div class="form-group">
          <label for="category_id">Category <span class="required">*</span></label>
          <select id="category_id" name="category_id" class="form-control" required>
            <option value="">— Select Category —</option>
            <?php
              $cats = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
              while ($cat = $cats->fetch_assoc()):
                $sel = ($blog['category_id'] == $cat['id']) ? 'selected' : '';
            ?>
              <option value="<?= $cat['id'] ?>" <?= $sel ?>><?= htmlspecialchars($cat['name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="image">Blog Image <small>(Leave empty to keep current)</small></label>
          <?php if ($blog['image']): ?>
            <div class="current-image">
              <img src="<?= UPLOAD_URL . htmlspecialchars($blog['image']) ?>"
                   alt="Current Image" class="current-img-thumb"/>
              <small>Current image</small>
            </div>
          <?php endif; ?>
          <input type="file" id="image" name="image" class="form-control"
                 accept="image/jpeg,image/png,image/webp,image/gif"/>
          <div id="imagePreview" class="img-preview-wrap" style="display:none;">
            <img id="previewImg" src="" alt="New Preview"/>
          </div>
        </div>

      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">
          <i class="fa-solid fa-floppy-disk"></i> Update Blog
        </button>
        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
      </div>

    </form>
  </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
  ClassicEditor
    .create(document.querySelector('#full_content'))
    .catch(err => console.error(err));

  document.getElementById('image').addEventListener('change', function () {
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = e => {
        document.getElementById('previewImg').src = e.target.result;
        document.getElementById('imagePreview').style.display = 'block';
      };
      reader.readAsDataURL(file);
    }
  });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>