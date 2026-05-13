<?php
// ============================================================
// JobYaari Blog Management System
// File: includes/header.php
// Purpose: Frontend site header — top bar, logo, navigation
// Included at the top of: index.php, blog-detail.php
// ============================================================

// Load config + functions if not already loaded
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/config.php';
}
if (!function_exists('getCategories')) {
    require_once __DIR__ . '/functions.php';
}

// Fetch categories for the navigation menu
$navCategories = getCategories($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="<?= e($metaDesc ?? 'JobYaari — Latest Government Jobs, Results, Admit Cards and Career Updates.') ?>"/>
  <meta name="keywords"    content="government jobs, sarkari naukri, results, admit card, latest jobs, JobYaari"/>
  <meta name="author"      content="JobYaari"/>

  <!-- Open Graph (for social sharing) -->
  <meta property="og:title"       content="<?= e($pageTitle ?? SITE_NAME) ?>"/>
  <meta property="og:description" content="<?= e($metaDesc  ?? '') ?>"/>
  <meta property="og:type"        content="website"/>
  <meta property="og:url"         content="<?= SITE_URL ?>"/>

  <title><?= e($pageTitle ?? SITE_NAME . ' — ' . SITE_TAGLINE) ?></title>

  <!-- Google Fonts: Sora (UI) + Merriweather (content) -->
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=Merriweather:wght@400;700&display=swap"
        rel="stylesheet"/>

  <!-- Font Awesome 6 Icons -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <!-- Main Frontend CSS -->
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css"/>
</head>
<body data-siteurl="<?= SITE_URL ?>">

<!-- ============================================================
     TOP BAR — thin strip above header
     ============================================================ -->
<div class="topbar">
  <div class="container topbar-inner">
    <span class="topbar-news">
      <i class="fa-solid fa-bolt"></i>
      Latest: RRB NTPC 2025 — 11,558 Vacancies Released!
    </span>
    <span class="topbar-date">
      <i class="fa-regular fa-calendar"></i>
      <?= date('l, d F Y') ?>
    </span>
  </div>
</div>

<!-- ============================================================
     MAIN HEADER — logo + navigation
     ============================================================ -->
<header class="site-header" id="siteHeader">
  <div class="container header-inner">

    <!-- Logo -->
    <a href="<?= SITE_URL ?>" class="site-logo">
      <div class="logo-icon">
        <i class="fa-solid fa-pen-nib"></i>
      </div>
      <div class="logo-text">
        <span class="logo-name"><?= SITE_NAME ?></span>
        <span class="logo-tag"><?= SITE_TAGLINE ?></span>
      </div>
    </a>

    <!-- Desktop Navigation -->
    <nav class="site-nav" id="siteNav" role="navigation" aria-label="Main navigation">
      <a href="<?= SITE_URL ?>"
         class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">
        <i class="fa-solid fa-house"></i> Home
      </a>

      <?php foreach ($navCategories as $cat): ?>
        <a href="<?= SITE_URL ?>?cat=<?= $cat['id'] ?>"
           class="nav-link">
          <?= e($cat['name']) ?>
        </a>
      <?php endforeach; ?>

      <a href="<?= SITE_URL ?>/admin/login.php" class="nav-link nav-admin">
        <i class="fa-solid fa-lock"></i> Admin
      </a>
    </nav>

    <!-- Mobile Hamburger Button -->
    <button class="hamburger"
            id="hamburger"
            aria-label="Toggle navigation menu"
            aria-expanded="false"
            aria-controls="siteNav">
      <span class="ham-line"></span>
      <span class="ham-line"></span>
      <span class="ham-line"></span>
    </button>

  </div>
</header>
<!-- End Site Header -->