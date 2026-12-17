<header class="header">
    <div class="header-left">
        <button class="hamburger" id="hamburgerBtn" type="button" aria-label="باز کردن منو" aria-controls="sidebar" aria-expanded="false">
            <span class="hamburger-icon" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
        <div class="date-badge">
            <i class="fas fa-calendar-alt"></i>
            <span id="currentDate"></span>
        </div>
    </div>
    <div class="header-right">
        <button class="theme-toggle" id="themeToggle">
            <i class="fas fa-moon"></i>
        </button>
        
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> خروج
            </button>
        </form>
    </div>
</header>

<script>
    // Toggle Sidebar on Mobile
    (function() {
        const hamburger = document.getElementById('hamburgerBtn');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        
        if (hamburger && sidebar) {
            const closeSidebar = function() {
                sidebar.classList.remove('open');
                hamburger.setAttribute('aria-expanded', 'false');
                hamburger.setAttribute('aria-label', 'باز کردن منو');
                if (mainContent) mainContent.classList.remove('expanded');
            };

            hamburger.addEventListener('click', function() {
                const isOpen = sidebar.classList.toggle('open');
                hamburger.setAttribute('aria-expanded', String(isOpen));
                hamburger.setAttribute('aria-label', isOpen ? 'بستن منو' : 'باز کردن منو');
                if (mainContent) mainContent.classList.toggle('expanded');
            });

            sidebar.addEventListener('click', function(event) {
                if (event.target instanceof Element && event.target.closest('a')) {
                    closeSidebar();
                }
            });

            document.addEventListener('click', function(event) {
                if (sidebar.classList.contains('open') && event.target instanceof Node
                    && !sidebar.contains(event.target) && !hamburger.contains(event.target)) {
                    closeSidebar();
                }
            });

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape' && sidebar.classList.contains('open')) {
                    closeSidebar();
                    hamburger.focus();
                }
            });
        }
    })();
</script>
