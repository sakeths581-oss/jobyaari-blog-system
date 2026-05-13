<?php
// ============================================================
// File: admin/add-blog.php
// Purpose: Add a new blog post with image upload + CKEditor
// ============================================================

require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Add Blog';

// ── Fetch categories for dropdown ──
$categories = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");

$error   = '';
$success = '';

// ── Handle Form Submit ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title     = trim($_POST['title']       ?? '');
    $short_desc= trim($_POST['short_desc']  ?? '');
    $content   = $_POST['full_content']     ?? '';   // HTML from CKEditor
    $cat_id    = (int)($_POST['category_id']?? 0);
    $imageName = null;

    // ── Validation ──
    if (empty($title) || empty($short_desc) || empty($content) || $cat_id === 0) {
        $error = 'All fields are required.';

    } else {

        // ── Image Upload ──
        if (!empty($_FILES['image']['name'])) {

            $file     = $_FILES['image'];
            $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $mimeType = mime_content_type($file['tmp_name']);

            if ($file['size'] > MAX_FILE_SIZE) {
                $error = 'Image must be under 2MB.';
            } elseif (!in_array($mimeType, allowed_types()) || !in_array($ext, allowed_exts())) {
                $error = 'Only JPG, PNG, WEBP, GIF images are allowed.';
            } else {
                // Generate unique filename
                $imageName = uniqid('blog_', true) . '.' . $ext;
                $destPath  = UPLOAD_DIR . $imageName;

                if (!move_uploaded_file($file['tmp_name'], $destPath)) {
                    $error     = 'Image upload failed. Check folder permissions.';
                    $imageName = null;
                }
            }
        }

        // ── Insert into DB if no error ──
        if (empty($error)) {
            $stmt = $conn->prepare(
                "INSERT INTO blogs (title, short_description, full_content, category_id, image)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->bind_param('sssds', $title, $short_desc, $content, $cat_id, $imageName);

            if ($stmt->execute()) {
                $success = 'Blog published successfully!';
            } else {
                $error = 'Database error: ' . $stmt->error;
            }
            $stmt->close();
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- ── Page Header ── -->
<div class="page-header">
  <div>
    <h1 class="page-title"><i class="fa-solid fa-plus"></i> Add New Blog</h1>
    <p class="page-sub">Fill in the details below to publish a new post</p>
  </div>
  <a href="dashboard.php" class="btn btn-secondary">
    <i class="fa-solid fa-arrow-left"></i> Back
  </a>
</div>

<!-- ── Alerts ── -->
<?php if ($error): ?>
  <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($success): ?>
  <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<!-- ── Form Card ── -->
<div class="card">
  <div class="card-body">
    <form method="POST" action="add-blog.php" enctype="multipart/form-data" id="blogForm">

      <!-- Title -->
      <div class="form-group">
        <label for="title">Blog Title <span class="required">*</span></label>
        <input type="text" id="title" name="title" class="form-control"
               placeholder="Enter blog title..."
               value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required/>
      </div>

      <!-- Short Description -->
      <div class="form-group">
        <label for="short_desc">Short Description <span class="required">*</span></label>
        <textarea id="short_desc" name="short_desc" class="form-control"
                  rows="3" placeholder="Brief summary shown on blog cards..."
                  required><?= htmlspecialchars($_POST['short_desc'] ?? '') ?></textarea>
      </div>

      <!-- Full Content (CKEditor) -->
      <div class="form-group">
        <label for="full_content">Full Content <span class="required">*</span></label>
        <textarea id="full_content" name="full_content" class="form-control"
                  rows="10"><?= $_POST['full_content'] ?? '' ?></textarea>
      </div>

      <!-- Category + Image (two columns) -->
      <div class="form-row">

        <div class="form-group">
          <label for="category_id">Category <span class="required">*</span></label>
          <select id="category_id" name="category_id" class="form-control" required>
            <option value="">— Select Category —</option>
            <?php
              // Re-run query each time to avoid pointer issues
              $cats = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
              while ($cat = $cats->fetch_assoc()):
                $sel = (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id'])
                       ? 'selected' : '';
            ?>
              <option value="<?= $cat['id'] ?>" <?= $sel ?>><?= htmlspecialchars($cat['name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="image">Blog Image <small>(JPG/PNG/WEBP, max 2MB)</small></label>
          <input type="file" id="image" name="image" class="form-control"
                 accept="image/jpeg,image/png,image/webp,image/gif"/>
          <div id="imagePreview" class="img-preview-wrap" style="display:none;">
            <img id="previewImg" src="" alt="Preview"/>
          </div>
        </div>

      </div>

      <!-- Submit -->
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">
          <i class="fa-solid fa-paper-plane"></i> Publish Blog
        </button>
        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
      </div>

    </form>
  </div>
</div>

<!-- CKEditor 5 CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
  // Initialize CKEditor on full_content textarea
  ClassicEditor
    .create(document.querySelector('#full_content'), {
      toolbar: [
        'heading', '|',
        'bold', 'italic', 'underline', '|',
        'bulletedList', 'numberedList', '|',
        'insertTable', '|',
        'imageUpload', 'blockQuote', '|',
        'undo', 'redo'
      ]
    })
    .catch(err => console.error(err));

  // Image preview before upload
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