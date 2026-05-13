<?php
// ============================================================
// JobYaari Blog Management System
// File: admin/login.php
// Purpose: Admin login with session-based authentication
// ============================================================

require_once __DIR__ . '/../includes/config.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error   = '';
$success = '';

// ---------- Handle Login Form Submission ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize input
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Basic validation
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';

    } else {
        // Fetch admin by username using prepared statement
        $stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin  = $result->fetch_assoc();
        $stmt->close();

        // Verify password with bcrypt
        if ($admin && password_verify($password, $admin['password'])) {
            // Regenerate session ID to prevent session fixation attack
            session_regenerate_id(true);

            // Store admin info in session
            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            // Redirect to dashboard
            header('Location: dashboard.php');
            exit;

        } else {
            $error = 'Invalid username or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login — <?= SITE_NAME ?></title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&display=swap" rel="stylesheet"/>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <style>
    /* ── Reset & Base ── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --brand:      #1a73e8;
      --brand-dark: #1558b0;
      --danger:     #e53935;
      --success:    #2e7d32;
      --bg:         #f0f4f9;
      --card:       #ffffff;
      --text:       #1f2937;
      --muted:      #6b7280;
      --border:     #d1d5db;
      --radius:     12px;
      --shadow:     0 8px 32px rgba(26,115,232,.13);
    }

    body {
      font-family: 'Sora', sans-serif;
      background: var(--bg);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    /* ── Background pattern ── */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background:
        radial-gradient(circle at 20% 20%, rgba(26,115,232,.08) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(26,115,232,.06) 0%, transparent 50%);
      pointer-events: none;
    }

    /* ── Card ── */
    .login-card {
      background: var(--card);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      width: 100%;
      max-width: 420px;
      padding: 44px 40px 36px;
      position: relative;
    }

    /* ── Logo / Header ── */
    .login-header {
      text-align: center;
      margin-bottom: 32px;
    }

    .login-logo {
      width: 58px;
      height: 58px;
      background: var(--brand);
      border-radius: 16px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 14px;
      box-shadow: 0 4px 14px rgba(26,115,232,.35);
    }

    .login-logo i {
      font-size: 26px;
      color: #fff;
    }

    .login-header h1 {
      font-size: 22px;
      font-weight: 700;
      color: var(--text);
      letter-spacing: -.3px;
    }

    .login-header p {
      font-size: 13.5px;
      color: var(--muted);
      margin-top: 4px;
    }

    /* ── Alerts ── */
    .alert {
      border-radius: 8px;
      padding: 11px 14px;
      font-size: 13.5px;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .alert-danger  { background: #fdecea; color: var(--danger);  border: 1px solid #f5c6c6; }
    .alert-success { background: #e8f5e9; color: var(--success); border: 1px solid #c8e6c9; }

    /* ── Form ── */
    .form-group {
      margin-bottom: 18px;
    }

    .form-group label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: var(--text);
      margin-bottom: 6px;
    }

    .input-wrap {
      position: relative;
    }

    .input-wrap i.icon {
      position: absolute;
      left: 13px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--muted);
      font-size: 14px;
    }

    .input-wrap input {
      width: 100%;
      padding: 11px 40px 11px 38px;
      border: 1.5px solid var(--border);
      border-radius: 8px;
      font-family: 'Sora', sans-serif;
      font-size: 14px;
      color: var(--text);
      background: #fafafa;
      transition: border-color .2s, box-shadow .2s;
      outline: none;
    }

    .input-wrap input:focus {
      border-color: var(--brand);
      box-shadow: 0 0 0 3px rgba(26,115,232,.12);
      background: #fff;
    }

    /* Toggle password eye */
    .toggle-pw {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      cursor: pointer;
      color: var(--muted);
      font-size: 14px;
      padding: 0;
      line-height: 1;
    }

    .toggle-pw:hover { color: var(--brand); }

    /* ── Submit Button ── */
    .btn-login {
      width: 100%;
      padding: 12px;
      background: var(--brand);
      color: #fff;
      border: none;
      border-radius: 8px;
      font-family: 'Sora', sans-serif;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: background .2s, transform .1s, box-shadow .2s;
      box-shadow: 0 4px 14px rgba(26,115,232,.3);
      margin-top: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .btn-login:hover  { background: var(--brand-dark); box-shadow: 0 6px 18px rgba(26,115,232,.4); }
    .btn-login:active { transform: scale(.98); }

    /* ── Footer note ── */
    .login-footer {
      text-align: center;
      margin-top: 24px;
      font-size: 12.5px;
      color: var(--muted);
    }

    .login-footer a {
      color: var(--brand);
      text-decoration: none;
      font-weight: 600;
    }

    .login-footer a:hover { text-decoration: underline; }

    /* ── Responsive ── */
    @media (max-width: 480px) {
      .login-card { padding: 32px 24px 28px; }
    }
  </style>
</head>
<body>

<div class="login-card">

  <!-- Header -->
  <div class="login-header">
    <div class="login-logo">
      <i class="fa-solid fa-pen-nib"></i>
    </div>
    <h1><?= SITE_NAME ?> Admin</h1>
    <p>Sign in to manage your blog</p>
  </div>

  <!-- Error Alert -->
  <?php if ($error): ?>
    <div class="alert alert-danger">
      <i class="fa-solid fa-circle-exclamation"></i>
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <!-- Success Alert -->
  <?php if ($success): ?>
    <div class="alert alert-success">
      <i class="fa-solid fa-circle-check"></i>
      <?= htmlspecialchars($success) ?>
    </div>
  <?php endif; ?>

  <!-- Login Form -->
  <form method="POST" action="login.php" autocomplete="off">

    <!-- Username -->
    <div class="form-group">
      <label for="username">Username</label>
      <div class="input-wrap">
        <i class="fa-solid fa-user icon"></i>
        <input
          type="text"
          id="username"
          name="username"
          placeholder="Enter admin username"
          value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
          required
          autocomplete="username"
        />
      </div>
    </div>

    <!-- Password -->
    <div class="form-group">
      <label for="password">Password</label>
      <div class="input-wrap">
        <i class="fa-solid fa-lock icon"></i>
        <input
          type="password"
          id="password"
          name="password"
          placeholder="Enter your password"
          required
          autocomplete="current-password"
        />
        <button type="button" class="toggle-pw" onclick="togglePassword()" title="Show/Hide password">
          <i class="fa-solid fa-eye" id="eyeIcon"></i>
        </button>
      </div>
    </div>

    <!-- Submit -->
    <button type="submit" class="btn-login">
      <i class="fa-solid fa-right-to-bracket"></i>
      Sign In
    </button>

  </form>

  <!-- Footer -->
  <div class="login-footer">
    <a href="<?= SITE_URL ?>">
      <i class="fa-solid fa-arrow-left"></i> Back to Website
    </a>
  </div>

</div>

<script>
  // Toggle password visibility
  function togglePassword() {
    const input   = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
      input.type       = 'text';
      eyeIcon.className = 'fa-solid fa-eye-slash';
    } else {
      input.type       = 'password';
      eyeIcon.className = 'fa-solid fa-eye';
    }
  }
</script>

</body>
</html>