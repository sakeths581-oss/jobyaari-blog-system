<?php
// ============================================================
// JobYaari Blog Management System
// File: admin/includes/header.php
// Purpose: Admin panel HTML head + navbar + sidebar
// ============================================================

require_once __DIR__ . '/../../includes/functions.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="robots" content="noindex, nofollow"/>
  <title><?= e($pageTitle ?? 'Admin') ?> — <?= SITE_NAME ?> Admin</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&display=swap"
        rel="stylesheet"/>

  <!-- Font Awesome -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <!-- Admin CSS -->
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css"/>
</head>
<body>

<!-- ============================================================
     TOP NAVBAR
     ============================================================ -->
<nav class="admin-navbar" role="navigation">
  <div class="navbar-left">
    <!-- Sidebar toggle (mobile) -->
    <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
      <i class="fa-solid fa-bars"></i>
    </button>
    <!-- Brand -->
    <a href="<?= SITE_URL ?>/admin/dashboard.php" class="navbar-brand">
      <i class="fa-solid fa-pen-nib"></i>
      <span><?= SITE_NAME ?> Admin</span>
    </a>
  </div>

  <div class="navbar-right">
    <!-- View website link -->
    <a href="<?= SITE_URL ?>" target="_blank" class="btn-view-site">
      <i class="fa-solid fa-globe"></i>
      <span>View Site</span>
    </a>
    <!-- Admin username -->
    <div class="admin-user-info">
      <div class="admin-avatar">
        <?= strtoupper(substr($_SESSION['admin_username'], 0, 1)) ?>
      </div>
      <span><?= e($_SESSION['admin_username']) ?></span>
    </div>
    <!-- Logout -->
    <a href="<?= SITE_URL ?>/admin/logout.php"
       class="btn-logout"
       onclick="return confirm('Are you sure you want to logout?')">
      <i class="fa-solid fa-right-from-bracket"></i>
      <span>Logout</span>
    </a>
  </div>
</nav>

<!-- ============================================================
     LAYOUT WRAPPER
     ============================================================ -->
<div class="admin-wrapper">

  <!-- ── SIDEBAR ── -->
  <aside class="admin-sidebar" id="adminSidebar" role="complementary">
    <ul class="sidebar-menu">

      <li class="menu-label">Main Menu</li>

      <li>
        <a href="<?= SITE_URL ?>/admin/dashboard.php"
           class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
          <i class="fa-solid fa-gauge"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <li>
        <a href="<?= SITE_URL ?>/admin/add-blog.php"
           class="<?= basename($_SERVER['PHP_SELF']) === 'add-blog.php' ? 'active' : '' ?>">
          <i class="fa-solid fa-plus"></i>
          <span>Add New Blog</span>
        </a>
      </li>

      <li class="menu-label">Content</li>

      <li>
        <a href="<?= SITE_URL ?>/admin/dashboard.php"
           class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
          <i class="fa-solid fa-newspaper"></i>
          <span>All Blogs</span>
        </a>
      </li>

      <li class="menu-label">Website</li>

      <li>
        <a href="<?= SITE_URL ?>" target="_blank">
          <i class="fa-solid fa-globe"></i>
          <span>View Website</span>
          <i class="fa-solid fa-arrow-up-right-from-square ext-icon"></i>
        </a>
      </li>

    </ul>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
      <span>
        <i class="fa-solid fa-circle" style="color:#22c55e;font-size:8px;"></i>
        <?= SITE_NAME ?> v1.0
      </span>
    </div>
  </aside>
  <!-- End Sidebar -->

  <!-- ── MAIN CONTENT AREA ── -->
  <main class="admin-content" id="adminContent" role="main">
  <!-- Page content starts here — closed by footer.php -->