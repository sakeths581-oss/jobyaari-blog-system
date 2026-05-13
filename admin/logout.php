<?php
// ============================================================
// File: admin/logout.php
// Purpose: Destroy session and redirect to login
// ============================================================

require_once __DIR__ . '/../includes/config.php';

// Destroy all session data
$_SESSION = [];
session_destroy();

header('Location: ' . SITE_URL . '/admin/login.php');
exit;