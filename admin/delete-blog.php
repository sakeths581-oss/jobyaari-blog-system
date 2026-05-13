<?php
// ============================================================
// File: admin/delete-blog.php
// Purpose: Delete a blog post + its image from server
// ============================================================

require_once __DIR__ . '/includes/auth.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    // Fetch image filename before deleting
    $stmt = $conn->prepare("SELECT image FROM blogs WHERE id = ? LIMIT 1");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $blog = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($blog) {
        // Delete image file from server if it exists
        if ($blog['image'] && file_exists(UPLOAD_DIR . $blog['image'])) {
            unlink(UPLOAD_DIR . $blog['image']);
        }

        // Delete blog from database
        $stmt = $conn->prepare("DELETE FROM blogs WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }
}

// Redirect back to dashboard
header('Location: dashboard.php?deleted=1');
exit;