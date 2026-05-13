<?php
// ============================================================
// JobYaari Blog Management System
// File: includes/footer.php
// Purpose: Frontend site footer + scripts
// Included at the bottom of: index.php, blog-detail.php
// ============================================================

// Make sure categories are available for footer
if (!isset($navCategories) || empty($navCategories)) {
    $navCategories = getCategories($conn);
}
?>

<!-- ============================================================
     SITE FOOTER
     ============================================================ -->
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">

      <!-- Column 1: About -->
      <div class="footer-col footer-about">
        <a href="<?= SITE_URL ?>" class="footer-logo">
          <i class="fa-solid fa-pen-nib"></i>
          <?= SITE_NAME ?>
        </a>
        <p>
          Your one-stop destination for the latest government jobs,
          exam results, admit cards, and career updates — updated daily.
        </p>
        <div class="footer-socials">
          <a href="#" class="social-btn" title="Facebook"  aria-label="Facebook">
            <i class="fa-brands fa-facebook-f"></i>
          </a>
          <a href="#" class="social-btn" title="Twitter"   aria-label="Twitter">
            <i class="fa-brands fa-x-twitter"></i>
          </a>
          <a href="#" class="social-btn" title="Telegram"  aria-label="Telegram">
            <i class="fa-brands fa-telegram"></i>
          </a>
          <a href="#" class="social-btn" title="YouTube"   aria-label="YouTube">
            <i class="fa-brands fa-youtube"></i>
          </a>
        </div>
      </div>

      <!-- Column 2: Categories -->
      <div class="footer-col">
        <h4 class="footer-heading">Categories</h4>
        <ul class="footer-links">
          <?php foreach ($navCategories as $cat): ?>
            <li>
              <a href="<?= SITE_URL ?>?cat=<?= $cat['id'] ?>">
                <i class="fa-solid fa-chevron-right"></i>
                <?= e($cat['name']) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Column 3: Quick Links -->
      <div class="footer-col">
        <h4 class="footer-heading">Quick Links</h4>
        <ul class="footer-links">
          <li>
            <a href="<?= SITE_URL ?>">
              <i class="fa-solid fa-chevron-right"></i> Home
            </a>
          </li>
          <li>
            <a href="<?= SITE_URL ?>/admin/login.php">
              <i class="fa-solid fa-chevron-right"></i> Admin Panel
            </a>
          </li>
        </ul>
      </div>

      <!-- Column 4: Important Links -->
      <div class="footer-col">
        <h4 class="footer-heading">Important Sites</h4>
        <ul class="footer-links">
          <li>
            <a href="https://ssc.nic.in" target="_blank" rel="noopener">
              <i class="fa-solid fa-chevron-right"></i> SSC Official
            </a>
          </li>
          <li>
            <a href="https://upsc.gov.in" target="_blank" rel="noopener">
              <i class="fa-solid fa-chevron-right"></i> UPSC Official
            </a>
          </li>
          <li>
            <a href="https://www.rrbcdg.gov.in" target="_blank" rel="noopener">
              <i class="fa-solid fa-chevron-right"></i> RRB Official
            </a>
          </li>
          <li>
            <a href="https://ibps.in" target="_blank" rel="noopener">
              <i class="fa-solid fa-chevron-right"></i> IBPS Official
            </a>
          </li>
          <li>
            <a href="https://rac.gov.in" target="_blank" rel="noopener">
              <i class="fa-solid fa-chevron-right"></i> DRDO RAC
            </a>
          </li>
        </ul>
      </div>

    </div><!-- end .footer-grid -->

    <!-- Footer Bottom Bar -->
    <div class="footer-bottom">
      <p>
        &copy; <?= date('Y') ?>
        <a href="<?= SITE_URL ?>"><?= SITE_NAME ?></a>.
        All rights reserved.
      </p>
      <p class="footer-credit">
        Built with <i class="fa-solid fa-heart" style="color:#e53935;"></i>
        using Core PHP &amp; MySQL
      </p>
    </div>

  </div>
</footer>
<!-- End Site Footer -->

<!-- ============================================================
     BACK TO TOP BUTTON
     ============================================================ -->
<button class="back-to-top" id="backToTop" title="Back to top" aria-label="Back to top">
  <i class="fa-solid fa-chevron-up"></i>
</button>

<!-- ============================================================
     SCRIPTS
     jQuery must load before main.js
     ============================================================ -->

<!-- jQuery 3.7.1 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/Q=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"></script>

<!-- Main Frontend JavaScript -->
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>

</body>
</html>