// ============================================================
// JobYaari Blog — Frontend JavaScript (jQuery + AJAX)
// ============================================================

$(document).ready(function () {

  // ── SITE_URL passed from PHP via inline script in footer ──
  // We read it from a meta tag or data attribute
  const siteUrl = $('body').data('siteurl') || '';
  const ajaxUrl = siteUrl + '/ajax/filter-blogs.php';

  // ── State ──
  let currentCat    = $('[data-cat].active').data('cat') || 0;
  let currentDate   = $('#dateFilter').val()             || '';
  let currentSearch = $('#searchInput').val()            || '';
  let ajaxTimer     = null;

  // ============================================================
  // HELPER: Run AJAX filter request
  // ============================================================
  function fetchBlogs() {
    const $grid = $('#blogGrid');

    // Show spinner
    $grid.html('<div class="spinner"><i class="fa-solid fa-spinner"></i></div>');

    $.ajax({
      url     : ajaxUrl,
      method  : 'POST',
      data    : {
        cat   : currentCat,
        date  : currentDate,
        search: currentSearch
      },
      success : function (html) {
        $grid.hide().html(html).fadeIn(260);

        // Update results count
        const count = $grid.find('.blog-card').length;
        $('#resultsInfo').html(
          '<span>' + count + ' post' + (count !== 1 ? 's' : '') + ' found</span>'
        );
      },
      error   : function () {
        $grid.html(
          '<div class="no-posts">' +
          '<i class="fa-solid fa-triangle-exclamation"></i>' +
          '<p>Something went wrong. Please try again.</p>' +
          '</div>'
        );
      }
    });
  }

  // ============================================================
  // CATEGORY FILTER BUTTONS
  // ============================================================
  $(document).on('click', '.filter-btn', function () {
    $('.filter-btn').removeClass('active');
    $(this).addClass('active');
    currentCat = $(this).data('cat');
    fetchBlogs();
  });

  // ============================================================
  // DATE FILTER
  // ============================================================
  $('#dateFilter').on('change', function () {
    currentDate = $(this).val();
    fetchBlogs();
  });

  // Clear date button
  $('#clearDate').on('click', function () {
    $('#dateFilter').val('');
    currentDate = '';
    fetchBlogs();
  });

  // ============================================================
  // SEARCH — debounced (waits 450ms after user stops typing)
  // ============================================================
  $('#searchInput').on('input', function () {
    clearTimeout(ajaxTimer);
    const val = $(this).val().trim();
    ajaxTimer = setTimeout(function () {
      currentSearch = val;
      fetchBlogs();
    }, 450);
  });

  // Search button click
  $('#searchBtn').on('click', function () {
    clearTimeout(ajaxTimer);
    currentSearch = $('#searchInput').val().trim();
    fetchBlogs();
  });

  // Enter key on search input
  $('#searchInput').on('keypress', function (e) {
    if (e.which === 13) {
      clearTimeout(ajaxTimer);
      currentSearch = $(this).val().trim();
      fetchBlogs();
    }
  });

  // ============================================================
  // RESET FILTERS (shown in no-posts message)
  // ============================================================
  $(document).on('click', '#resetFilters', function () {
    currentCat    = 0;
    currentDate   = '';
    currentSearch = '';
    $('#dateFilter').val('');
    $('#searchInput').val('');
    $('.filter-btn').removeClass('active');
    $('.filter-btn[data-cat="0"]').addClass('active');
    fetchBlogs();
  });

  // ============================================================
  // MOBILE HAMBURGER MENU
  // ============================================================
  $('#hamburger').on('click', function () {
    $('#siteNav').toggleClass('open');
    $(this).toggleClass('is-open');
  });

  // Close nav when clicking outside
  $(document).on('click', function (e) {
    if (!$(e.target).closest('.site-header').length) {
      $('#siteNav').removeClass('open');
      $('#hamburger').removeClass('is-open');
    }
  });

  // ============================================================
  // STICKY HEADER SHADOW
  // ============================================================
  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 10) {
      $('.site-header').addClass('scrolled');
    } else {
      $('.site-header').removeClass('scrolled');
    }
  });

});