<?php
// ============================================================
// JobYaari Blog Management System
// File: admin/includes/auth.php
// Purpose: Protect every admin page — redirect if not logged in
// HOW TO USE: Include this at the very TOP of every admin page
//
// Example:
//   require_once __DIR__ . '/includes/auth.php';
// ============================================================

// Load config (starts session too)
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../../includes/config.php';
}

// Check if admin session exists
if (!isset($_SESSION['admin_id']) || empty($_SESSION['admin_id'])) {
    // Save the page they tried to visit (for redirect after login)
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];

    // Redirect to login page
    header('Location: ' . SITE_URL . '/admin/login.php');
    exit;
}

// Optional: Verify admin still exists in DB
// (Catches deleted admin accounts mid-session)
if (!isset($_SESSION['admin_verified'])) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT id FROM admins WHERE id = ? LIMIT 1"
    );
    $stmt->bind_param('i', $_SESSION['admin_id']);
    $stmt->execute();
    $exists = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$exists) {
        // Admin account was deleted — force logout
        session_destroy();
        header('Location: ' . SITE_URL . '/admin/login.php');
        exit;
    }

    // Mark as verified for this session (avoid DB hit on every page)
    $_SESSION['admin_verified'] = true;
}