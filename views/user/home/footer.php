<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Initialize sidebar state from session or default
  document.addEventListener('DOMContentLoaded', function() {
    // Ensure sidebar is closed by default on mobile
    if (window.innerWidth < 768 && typeof window.toggleSidebar === 'function') {
      window.toggleSidebar(false);
    }
  });
</script>

</html>