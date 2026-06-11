/* ClinicDesk - Custom JS */

// Auto-dismiss alerts after 4 seconds
document.addEventListener('DOMContentLoaded', function () {
  setTimeout(function () {
    document.querySelectorAll('.alert-dismissible').forEach(function (el) {
      if (typeof bootstrap !== 'undefined') {
        bootstrap.Alert.getOrCreateInstance(el).close();
      } else if (typeof $ !== 'undefined') {
        $(el).fadeOut(500, function () { $(this).remove(); });
      }
    });
  }, 4000);

  // Confirm before dangerous actions (cancel/deactivate)
  document.querySelectorAll('[data-confirm]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      if (!confirm(this.dataset.confirm || 'Are you sure?')) {
        e.preventDefault();
      }
    });
  });

  // Prevent double form submission
  document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function () {
      var btn = form.querySelector('[type=submit]');
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Processing...';
      }
    });
  });
});
