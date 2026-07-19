
    // Theme toggle
    const themeToggle = document.getElementById('themeToggle');
    const body = document.body;

    function updateThemeButton() {
        if (body.classList.contains('dark-mode')) {
            themeToggle.innerHTML = '<i class="bi bi-sun-fill"></i>';
        } else {
            themeToggle.innerHTML = '<i class="bi bi-moon-fill"></i>';
        }
    }

    // Load saved theme
    if (localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark-mode');
    }

    updateThemeButton();

    themeToggle.addEventListener('click', function () {
        body.classList.toggle('dark-mode');
        localStorage.setItem('theme', body.classList.contains('dark-mode') ? 'dark' : 'light');
        updateThemeButton();
    });
