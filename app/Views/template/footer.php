<!-- FOOTER -->
<footer class=" p-6 bg-slate-200 text-center text-sm text-gray-700 shadow-inner w-full">
  &copy; <?= date('Y') ?> TK Negeri Sagarahiang. Hak Cipta Dilindungi.
</footer>
<script>
  AOS.init();
</script>
<!-- SIDEBAR TOGGLE SCRIPT -->
<script>
  const sidebar = document.getElementById('sidebar');
  const toggle = document.getElementById('menu-toggle');

  if (localStorage.getItem('sidebarCollapsed') === 'true') {
    sidebar.classList.remove('w-64');
    sidebar.classList.add('w-20');
  }

  toggle.addEventListener('click', () => {
    sidebar.classList.toggle('w-64');
    sidebar.classList.toggle('w-20');

    const collapsed = sidebar.classList.contains('w-20');
    localStorage.setItem('sidebarCollapsed', collapsed);
  });
</script>

</body>
</html>