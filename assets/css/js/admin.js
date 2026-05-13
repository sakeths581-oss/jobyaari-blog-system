// ============================================================
// JobYaari Blog — Admin Panel JavaScript
// ============================================================

$(document).ready(function () {

  // ── Sidebar toggle (mobile) ──
  $('#sidebarToggle').on('click', function () {
    $('#adminSidebar').toggleClass('open');
  });

  // ── Auto-hide alerts after 4 seconds ──
  setTimeout(function () {
    $('.alert').fadeOut(500);
  }, 4000);

  // ── Confirm delete (extra guard besides inline onclick) ──
  $(document).on('click', '.btn-delete', function (e) {
    if (!confirm('Are you sure you want to delete this blog? This cannot be undone.')) {
      e.preventDefault();
    }
  });

  // ── Image preview on file select ──
  $(document).on('change', 'input[type="file"]', function () {
    const file = this.files[0];
    if (!file) return;

    // Validate size client-side (2MB)
    if (file.size > 2 * 1024 * 1024) {
      alert('Image must be under 2MB.');
      this.value = '';
      return;
    }

    const reader = new FileReader();
    reader.onload = function (e) {
      $('#previewImg').attr('src', e.target.result);
      $('#imagePreview').show();
    };
    reader.readAsDataURL(file);
  });

});