    </main>

    <!-- Footer -->
    <footer class="px-4 sm:px-6 lg:px-8 py-4 border-t border-slate-200 dark:border-slate-800">
        <p class="text-center text-xs text-slate-400">&copy; <script>document.write(new Date().getFullYear())</script> SMKN 1 Dlanggu. Admin Panel.</p>
    </footer>
</div>

<script>
    // Sidebar Toggle
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }

    // Dark Mode
    function toggleDarkMode() {
        document.documentElement.classList.toggle('dark');
        localStorage.setItem('adminDark', document.documentElement.classList.contains('dark') ? 'yes' : 'no');
    }
    if (localStorage.getItem('adminDark') === 'yes') {
        document.documentElement.classList.add('dark');
    }
</script>
</body>
</html>
