
    // Theme toggle
    const adminThemeToggle = document.getElementById('adminThemeToggle');
    const adminBody = document.body;

    function updateAdminThemeButton() {
        adminThemeToggle.innerHTML = adminBody.classList.contains('dark-mode')
            ? '<i class="bi bi-sun"></i>'
            : '<i class="bi bi-moon-stars"></i>';
    }

    if (localStorage.getItem('admin-theme') === 'dark') {
        adminBody.classList.add('dark-mode');
    }
    updateAdminThemeButton();

    adminThemeToggle.addEventListener('click', function () {
        adminBody.classList.toggle('dark-mode');
        localStorage.setItem('admin-theme', adminBody.classList.contains('dark-mode') ? 'dark' : 'light');
        updateAdminThemeButton();
    });

    // Sidebar toggle (hamburger)
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggleBtn = document.getElementById('sidebarToggle');

    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
    }

    function openSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('active');
    }

    toggleBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        if (sidebar.classList.contains('open')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    overlay.addEventListener('click', closeSidebar);

    window.addEventListener('resize', function() {
        if (window.innerWidth > 991) {
            closeSidebar();
        }
    });

    // Close sidebar when clicking a nav link (mobile)
    document.querySelectorAll('.sidebar-nav a, .sidebar-footer a, .sidebar-section .btn').forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 991) {
                closeSidebar();
            }
        });
    });
