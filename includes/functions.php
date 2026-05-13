<?php
// ============================================================
// JobYaari Blog Management System
// File: includes/functions.php
// Purpose: All reusable helper functions used across the site
// ============================================================


// ============================================================
// 1. TEXT HELPERS
// ============================================================

/**
 * Truncate plain text to N characters
 * Strips HTML tags first (safe for CKEditor output)
 *
 * Usage: truncate($blog['short_description'], 120)
 */
function truncate(string $text, int $limit = 120): string {
    $plain = strip_tags($text);
    $plain = trim($plain);
    if (mb_strlen($plain) <= $limit) {
        return $plain;
    }
    // Cut at word boundary so words don't get chopped mid-way
    $cut = mb_substr($plain, 0, $limit);
    $lastSpace = mb_strrpos($cut, ' ');
    if ($lastSpace !== false) {
        $cut = mb_substr($cut, 0, $lastSpace);
    }
    return $cut . '...';
}

/**
 * Sanitize output — prevent XSS attacks
 * Always use this when printing user-supplied data in HTML
 *
 * Usage: e($blog['title'])
 */
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Clean a string for use in a URL slug
 * Example: "Latest Jobs 2025!" → "latest-jobs-2025"
 *
 * Usage: slugify($category['name'])
 */
function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

/**
 * Convert plain text line breaks to <br> tags
 * Safe HTML output
 */
function nl2br_safe(string $text): string {
    return nl2br(e($text));
}


// ============================================================
// 2. DATE & TIME HELPERS
// ============================================================

/**
 * Format a MySQL datetime string to readable date
 * Example: "2025-05-13 09:00:00" → "13 May 2025"
 *
 * Usage: formatDate($blog['created_at'])
 */
function formatDate(string $date): string {
    if (empty($date)) return '—';
    return date('d M Y', strtotime($date));
}

/**
 * Format date with time
 * Example: "2025-05-13 09:00:00" → "13 May 2025, 09:00 AM"
 */
function formatDateTime(string $date): string {
    if (empty($date)) return '—';
    return date('d M Y, h:i A', strtotime($date));
}

/**
 * How long ago was this date?
 * Example: "3 days ago", "2 hours ago", "Just now"
 *
 * Usage: timeAgo($blog['created_at'])
 */
function timeAgo(string $date): string {
    if (empty($date)) return '—';

    $now  = time();
    $past = strtotime($date);
    $diff = $now - $past;

    if ($diff < 60) {
        return 'Just now';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' minute' . ($mins > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 86400) {
        $hrs = floor($diff / 3600);
        return $hrs . ' hour' . ($hrs > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 2592000) {
        $weeks = floor($diff / 604800);
        return $weeks . ' week' . ($weeks > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 31536000) {
        $months = floor($diff / 2592000);
        return $months . ' month' . ($months > 1 ? 's' : '') . ' ago';
    } else {
        $years = floor($diff / 31536000);
        return $years . ' year' . ($years > 1 ? 's' : '') . ' ago';
    }
}


// ============================================================
// 3. IMAGE HELPERS
// ============================================================

/**
 * Return blog image URL or fallback placeholder
 * Checks if image file physically exists on server
 *
 * Usage: blogImage($blog['image'])
 */
function blogImage(string|null $image): string {
    if (
        !empty($image) &&
        file_exists(UPLOAD_DIR . $image)
    ) {
        return UPLOAD_URL . rawurlencode($image);
    }
    // Return placeholder image
    return SITE_URL . '/assets/images/placeholder.jpg';
}

/**
 * Validate an uploaded image file
 * Returns array: ['success' => bool, 'error' => string]
 *
 * Usage: $check = validateImage($_FILES['image']);
 *        if (!$check['success']) { echo $check['error']; }
 */
function validateImage(array $file): array {
    // No file uploaded
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'error' => ''];
    }

    // Upload error from PHP
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $phpErrors = [
            UPLOAD_ERR_INI_SIZE   => 'File exceeds server max size limit.',
            UPLOAD_ERR_FORM_SIZE  => 'File exceeds form max size limit.',
            UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'No temporary folder found.',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
        ];
        $msg = $phpErrors[$file['error']] ?? 'Unknown upload error.';
        return ['success' => false, 'error' => $msg];
    }

    // Check file size (max 2MB)
    if ($file['size'] > MAX_FILE_SIZE) {
        $maxMb = MAX_FILE_SIZE / (1024 * 1024);
        return [
            'success' => false,
            'error'   => "Image is too large. Maximum allowed size is {$maxMb}MB."
        ];
    }

    // Check MIME type (real file type, not just extension)
    $mimeType = mime_content_type($file['tmp_name']);
    if (!in_array($mimeType, unserialize(ALLOWED_TYPES), true)) {
        return [
            'success' => false,
            'error'   => 'Invalid file type. Only JPG, PNG, WEBP, and GIF are allowed.'
        ];
    }

    // Check file extension
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, unserialize(ALLOWED_EXTS), true)) {
        return [
            'success' => false,
            'error'   => 'Invalid file extension. Allowed: jpg, jpeg, png, webp, gif.'
        ];
    }

    return ['success' => true, 'error' => ''];
}

/**
 * Upload a validated image to the uploads/blogs/ folder
 * Returns ['success' => bool, 'filename' => string, 'error' => string]
 *
 * Usage: $upload = uploadImage($_FILES['image']);
 *        if ($upload['success']) { $imageName = $upload['filename']; }
 */
function uploadImage(array $file): array {
    // No file uploaded — not an error, just skip
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'filename' => null, 'error' => ''];
    }

    // Validate first
    $check = validateImage($file);
    if (!$check['success']) {
        return ['success' => false, 'filename' => null, 'error' => $check['error']];
    }

    // Generate a unique filename to prevent overwriting
    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = 'blog_' . uniqid('', true) . '_' . time() . '.' . $ext;
    $destPath = UPLOAD_DIR . $filename;

    // Make sure upload directory exists
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    // Move uploaded file from temp to destination
    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return [
            'success'  => false,
            'filename' => null,
            'error'    => 'Could not save image. Check uploads/blogs/ folder permissions (set to 755).'
        ];
    }

    return ['success' => true, 'filename' => $filename, 'error' => ''];
}

/**
 * Delete a blog image from the server
 * Silently skips if file doesn't exist
 *
 * Usage: deleteImage($blog['image']);
 */
function deleteImage(string|null $image): void {
    if (!empty($image)) {
        $path = UPLOAD_DIR . $image;
        if (file_exists($path) && is_file($path)) {
            unlink($path);
        }
    }
}


// ============================================================
// 4. DATABASE QUERY HELPERS
// ============================================================

/**
 * Get all categories from the database
 * Returns array of ['id', 'name', 'slug', 'description']
 *
 * Usage: $categories = getCategories($conn);
 */
function getCategories(mysqli $conn): array {
    $result = $conn->query(
        "SELECT id, name, slug, description
         FROM categories
         ORDER BY name ASC"
    );
    $cats = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $cats[] = $row;
        }
        $result->free();
    }
    return $cats;
}

/**
 * Get a single category by ID
 * Returns array or null if not found
 */
function getCategoryById(mysqli $conn, int $id): array|null {
    $stmt = $conn->prepare(
        "SELECT id, name, slug, description FROM categories WHERE id = ? LIMIT 1"
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

/**
 * Get filtered + searched blogs
 * Used by both index.php and ajax/filter-blogs.php
 *
 * @param mysqli $conn     Database connection
 * @param int    $catId    Category ID filter (0 = all)
 * @param string $date     Date filter in YYYY-MM-DD format ('' = all)
 * @param string $search   Search keyword ('' = all)
 * @param int    $limit    Max number of results (0 = no limit)
 *
 * Usage: $blogs = getBlogs($conn, 2, '2025-05-13', 'SSC', 10);
 */
function getBlogs(
    mysqli $conn,
    int    $catId  = 0,
    string $date   = '',
    string $search = '',
    int    $limit  = 0
): array {
    // Build WHERE conditions dynamically
    $where  = ['b.is_active = 1'];
    $params = [];
    $types  = '';

    // Category filter
    if ($catId > 0) {
        $where[]  = 'b.category_id = ?';
        $params[] = $catId;
        $types   .= 'i';
    }

    // Date filter (exact date match)
    if (!empty($date)) {
        $where[]  = 'DATE(b.created_at) = ?';
        $params[] = $date;
        $types   .= 's';
    }

    // Search filter (title OR short_description)
    if (!empty($search)) {
        $like     = '%' . $search . '%';
        $where[]  = '(b.title LIKE ? OR b.short_description LIKE ?)';
        $params[] = $like;
        $params[] = $like;
        $types   .= 'ss';
    }

    // Build final SQL
    $sql = "SELECT
                b.id,
                b.title,
                b.short_description,
                b.image,
                b.views,
                b.created_at,
                c.id   AS cat_id,
                c.name AS category,
                c.slug AS cat_slug
            FROM blogs b
            JOIN categories c ON b.category_id = c.id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY b.created_at DESC";

    // Optional limit
    if ($limit > 0) {
        $sql .= ' LIMIT ' . (int)$limit;
    }

    // Prepare and execute
    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch all rows into array
    $blogs = [];
    while ($row = $result->fetch_assoc()) {
        $blogs[] = $row;
    }
    $stmt->close();

    return $blogs;
}

/**
 * Get a single blog post by ID
 * Returns array or null if not found
 *
 * Usage: $blog = getBlogById($conn, 5);
 */
function getBlogById(mysqli $conn, int $id): array|null {
    $stmt = $conn->prepare(
        "SELECT
             b.id,
             b.title,
             b.short_description,
             b.full_content,
             b.image,
             b.views,
             b.is_active,
             b.created_at,
             b.updated_at,
             c.id   AS cat_id,
             c.name AS category,
             c.slug AS cat_slug
         FROM blogs b
         JOIN categories c ON b.category_id = c.id
         WHERE b.id = ?
         LIMIT 1"
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

/**
 * Get related blog posts (same category, exclude current)
 *
 * Usage: $related = getRelatedBlogs($conn, $catId, $currentId, 3);
 */
function getRelatedBlogs(
    mysqli $conn,
    int    $catId,
    int    $excludeId,
    int    $limit = 3
): array {
    $stmt = $conn->prepare(
        "SELECT b.id, b.title, b.image, b.created_at, c.name AS category
         FROM blogs b
         JOIN categories c ON b.category_id = c.id
         WHERE b.category_id = ?
           AND b.id != ?
           AND b.is_active = 1
         ORDER BY b.created_at DESC
         LIMIT ?"
    );
    $stmt->bind_param('iii', $catId, $excludeId, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $blogs  = [];
    while ($row = $result->fetch_assoc()) {
        $blogs[] = $row;
    }
    $stmt->close();
    return $blogs;
}

/**
 * Get recent blog posts for sidebar widget
 *
 * Usage: $recent = getRecentBlogs($conn, 5);
 */
function getRecentBlogs(mysqli $conn, int $limit = 5): array {
    $stmt = $conn->prepare(
        "SELECT b.id, b.title, b.image, b.created_at
         FROM blogs b
         WHERE b.is_active = 1
         ORDER BY b.created_at DESC
         LIMIT ?"
    );
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $blogs  = [];
    while ($row = $result->fetch_assoc()) {
        $blogs[] = $row;
    }
    $stmt->close();
    return $blogs;
}

/**
 * Increment blog post view count by 1
 * Call this on blog-detail.php when a post is opened
 *
 * Usage: incrementViews($conn, $blog['id']);
 */
function incrementViews(mysqli $conn, int $blogId): void {
    $stmt = $conn->prepare(
        "UPDATE blogs SET views = views + 1 WHERE id = ?"
    );
    $stmt->bind_param('i', $blogId);
    $stmt->execute();
    $stmt->close();
}

/**
 * Get total count of blogs (optional: by category)
 *
 * Usage: $total = getBlogCount($conn);
 *        $total = getBlogCount($conn, 2); // only category 2
 */
function getBlogCount(mysqli $conn, int $catId = 0): int {
    if ($catId > 0) {
        $stmt = $conn->prepare(
            "SELECT COUNT(*) AS cnt FROM blogs
             WHERE category_id = ? AND is_active = 1"
        );
        $stmt->bind_param('i', $catId);
    } else {
        $stmt = $conn->prepare(
            "SELECT COUNT(*) AS cnt FROM blogs WHERE is_active = 1"
        );
    }
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return (int)($row['cnt'] ?? 0);
}


// ============================================================
// 5. ADMIN HELPERS
// ============================================================

/**
 * Check if admin is logged in
 * Returns true/false
 *
 * Usage: if (!isAdminLoggedIn()) { redirect(SITE_URL . '/admin/login.php'); }
 */
function isAdminLoggedIn(): bool {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

/**
 * Redirect to a URL and stop execution
 *
 * Usage: redirect(SITE_URL . '/admin/dashboard.php');
 */
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

/**
 * Set a flash message in session
 * Display it once on the next page load
 *
 * Usage:
 *   setFlash('success', 'Blog published successfully!');
 *   setFlash('error', 'Something went wrong.');
 */
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = [
        'type'    => $type,    // 'success' or 'error'
        'message' => $message
    ];
}

/**
 * Get and clear the flash message
 * Returns array ['type'=>..., 'message'=>...] or null
 *
 * Usage:
 *   $flash = getFlash();
 *   if ($flash) { echo $flash['message']; }
 */
function getFlash(): array|null {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']); // Clear after reading
        return $flash;
    }
    return null;
}

/**
 * Display flash message HTML (call inside admin pages)
 * Auto-renders the alert box if a flash message exists
 *
 * Usage: showFlash();
 */
function showFlash(): void {
    $flash = getFlash();
    if (!$flash) return;

    $type    = $flash['type'] === 'success' ? 'alert-success' : 'alert-danger';
    $icon    = $flash['type'] === 'success'
               ? 'fa-circle-check'
               : 'fa-circle-exclamation';
    $message = e($flash['message']);

    echo "
    <div class=\"alert {$type}\">
        <i class=\"fa-solid {$icon}\"></i>
        {$message}
    </div>";
}


// ============================================================
// 6. SECURITY HELPERS
// ============================================================

/**
 * Generate a CSRF token and store in session
 * Call this when rendering a form
 *
 * Usage: $token = generateCsrfToken();
 *        <input type="hidden" name="csrf_token" value="<?= $token ?>">
 */
function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token on form submission
 * Call this at the top of POST handlers
 *
 * Usage: verifyCsrfToken($_POST['csrf_token'] ?? '');
 */
function verifyCsrfToken(string $token): void {
    if (
        empty($token) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        die('
        <div style="font-family:sans-serif;text-align:center;margin-top:80px;">
            <h2 style="color:#c0392b;">⚠️ Invalid Request</h2>
            <p>CSRF token mismatch. Please go back and try again.</p>
            <a href="javascript:history.back()"
               style="color:#1a73e8;">← Go Back</a>
        </div>');
    }
    // Regenerate token after successful verification
    unset($_SESSION['csrf_token']);
}

/**
 * Sanitize an integer from user input
 * Safe for use as a database ID
 *
 * Usage: $id = sanitizeInt($_GET['id']);
 */
function sanitizeInt(mixed $value): int {
    return (int) filter_var($value, FILTER_SANITIZE_NUMBER_INT);
}

/**
 * Sanitize a string from user input
 * Removes tags and trims whitespace
 *
 * Usage: $name = sanitizeString($_POST['name']);
 */
function sanitizeString(mixed $value): string {
    return trim(strip_tags((string)$value));
}