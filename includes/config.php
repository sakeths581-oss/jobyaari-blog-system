<?php
// ============================================================
// JobYaari Blog Management System
// File: includes/config.php
// Purpose: Database connection + site-wide constants
// Author: JobYaari
// ============================================================


// ============================================================
// DATABASE CONFIGURATION
// Your XAMPP MySQL settings
// ============================================================

define('DB_HOST',     'localhost');       // Host — always localhost on XAMPP
define('DB_PORT',     3307);             // Your XAMPP MySQL port (custom: 3307)
define('DB_USER',     'root');           // XAMPP default username
define('DB_PASS',     '');              // XAMPP default password (empty)
define('DB_NAME',     'jobyaari_blog'); // Your database name
define('DB_CHARSET',  'utf8mb4');        // Supports Hindi, emoji, all special chars


// ============================================================
// SITE CONFIGURATION
// Update SITE_URL when deploying to live hosting
// ============================================================

define('SITE_NAME',   'JobYaari');
define('SITE_TAGLINE','Latest Jobs, Results & Admit Cards');

// ── Local XAMPP URL ──
define('SITE_URL', 'http://localhost/JOBYAARI-BLOG-SYSTEM');
// NOTE: Apache runs on port 80 (default), MySQL runs on 3307
// Your browser URL will be: http://localhost/jobyaari-blog
// (port 80 is hidden by browsers automatically)

// ── When deploying to InfinityFree, change SITE_URL to: ──
// define('SITE_URL', 'https://yourdomain.infinityfreeapp.com');


// ============================================================
// IMAGE UPLOAD CONFIGURATION
// ============================================================

// Absolute server path — where uploaded images are physically saved
define('UPLOAD_DIR',  __DIR__ . '/../uploads/blogs/');

// Public web URL — used in <img src="..."> tags in HTML
define('UPLOAD_URL',  SITE_URL . '/uploads/blogs/');

// Maximum file size: 2MB in bytes
define('MAX_FILE_SIZE', 2 * 1024 * 1024);

// Allowed MIME types (checked server-side via mime_content_type())
define('ALLOWED_TYPES', serialize([
    'image/jpeg',
    'image/jpg',
    'image/png',
    'image/webp',
    'image/gif'
]));

// Allowed file extensions (checked alongside MIME type)
define('ALLOWED_EXTS', serialize([
    'jpg',
    'jpeg',
    'png',
    'webp',
    'gif'
]));


// ============================================================
// SESSION CONFIGURATION
// Start session safely — prevents "already started" warning
// when multiple files include this config
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    // Harden the session cookie
    session_set_cookie_params([
        'lifetime' => 0,           // Cookie expires when browser closes
        'path'     => '/',
        'secure'   => false,       // Set true on HTTPS (live server)
        'httponly' => true,        // JS cannot access session cookie
        'samesite' => 'Strict'     // Prevents CSRF attacks
    ]);
    session_start();
}


// ============================================================
// DATABASE CONNECTION
// Using MySQLi with custom port (3307)
// ============================================================

// MySQLi with port requires the hostname format: 'host:port'
// OR pass port as the 4th argument — we use the proper way below

$conn = new mysqli();

// Connect with explicit port (needed because you use port 3307)
$conn->real_connect(
    DB_HOST,     // hostname  → localhost
    DB_USER,     // username  → root
    DB_PASS,     // password  → (empty)
    DB_NAME,     // database  → jobyaari_blog
    DB_PORT      // port      → 3307
);


// ============================================================
// CONNECTION ERROR HANDLING
// ============================================================

if ($conn->connect_errno) {
    // Log the real error to PHP error log (not shown to user)
    error_log(
        '[JobYaari DB Error] ' .
        'Code: '    . $conn->connect_errno . ' | ' .
        'Message: ' . $conn->connect_error . ' | ' .
        'Port: '    . DB_PORT . ' | ' .
        'Time: '    . date('Y-m-d H:i:s')
    );

    // Show user-friendly error page
    http_response_code(500);
    die('
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8"/>
      <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
      <title>Connection Error — JobYaari</title>
      <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
          font-family: sans-serif;
          background: #f0f4f9;
          display: flex;
          align-items: center;
          justify-content: center;
          min-height: 100vh;
          padding: 20px;
        }
        .box {
          background: #fff;
          border-radius: 12px;
          padding: 40px;
          max-width: 500px;
          width: 100%;
          text-align: center;
          box-shadow: 0 4px 24px rgba(0,0,0,.1);
        }
        .icon  { font-size: 48px; margin-bottom: 16px; }
        h2     { color: #c0392b; margin-bottom: 10px; }
        p      { color: #555; font-size: 14px; line-height: 1.7; margin-bottom: 8px; }
        code   { background: #f8f8f8; padding: 2px 7px; border-radius: 4px;
                 font-size: 13px; color: #c0392b; }
        .steps { text-align: left; margin-top: 20px; padding-left: 18px; }
        .steps li { color: #444; font-size: 13.5px; margin-bottom: 6px; }
      </style>
    </head>
    <body>
      <div class="box">
        <div class="icon">⚠️</div>
        <h2>Database Connection Failed</h2>
        <p>Could not connect to MySQL on <code>localhost:3307</code></p>
        <p>Error Code: <code>' . $conn->connect_errno . '</code></p>
        <ul class="steps">
          <li>Open <strong>XAMPP Control Panel</strong></li>
          <li>Make sure <strong>MySQL</strong> is running (green)</li>
          <li>Confirm MySQL port is <strong>3307</strong> in XAMPP config</li>
          <li>Check database name is <strong>jobyaari_blog</strong></li>
          <li>Verify <code>includes/config.php</code> settings</li>
        </ul>
      </div>
    </body>
    </html>
    ');
}


// ============================================================
// SET CHARACTER SET
// Ensures all data (Hindi, emoji, special chars) works correctly
// ============================================================

if (!$conn->set_charset(DB_CHARSET)) {
    error_log('[JobYaari] Failed to set charset: ' . $conn->error);
}


// ============================================================
// TIMEZONE
// Set to Indian Standard Time
// ============================================================

date_default_timezone_set('Asia/Kolkata');

// Also tell MySQL to use IST for DATETIME columns
$conn->query("SET time_zone = '+05:30'");


// ============================================================
// HELPER FUNCTIONS (config-level utilities)
// ============================================================

/**
 * Safely close the DB connection
 * Call at the end of a script if needed
 */
function close_db(): void {
    global $conn;
    if ($conn instanceof mysqli) {
        $conn->close();
    }
}

/**
 * Get allowed MIME types as array
 * (unserializes the constant)
 */
function allowed_types(): array {
    return unserialize(ALLOWED_TYPES);
}

/**
 * Get allowed file extensions as array
 */
function allowed_exts(): array {
    return unserialize(ALLOWED_EXTS);
}

/**
 * Quick debug helper — only use during development
 * Usage: dd($variable);
 */
function dd(mixed $data): void {
    echo '<pre style="background:#1e293b;color:#7dd3fc;padding:16px;
          border-radius:8px;font-size:13px;overflow:auto;margin:10px;">';
    var_dump($data);
    echo '</pre>';
    exit;
}
?>