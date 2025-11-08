document.addEventListener('DOMContentLoaded', function() {
    var toggle = document.getElementById('sidebarToggle');
    var sideBar = document.querySelector('.sidebar');
    var themeToggle = document.getElementById('themeToggle');

    // Issue 1: showSidebar() was being called immediately, not passed as a reference.
    // Corrected to pass the function reference.
    if (toggle) { // Add a check to ensure the element exists
        toggle.addEventListener('click', showSidebar);
    }

    function showSidebar() {
        sideBar.style.display = sideBar.style.display === 'flex' ? 'none' : 'flex';
        // Issue 2: Transition assignment was incorrect. Should be a string.
        sideBar.style.transition = '.3s ease-in-out';
    }

    // This initial call to showSidebar() will execute immediately on DOMContentLoaded.
    // If you intend for the sidebar to be hidden initially and only shown on toggle,
    // you might want to remove or adjust this line.
    // showSidebar();

    // Theme persistence function
    function setTheme(name) {
        if (name === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
            document.documentElement.classList.add('dark-mode');
            try {
                document.body.setAttribute('data-theme', 'dark');
            } catch (e) {}
        } else {
            document.documentElement.removeAttribute('data-theme');
            document.documentElement.classList.remove('dark-mode');
            try {
                document.body.removeAttribute('data-theme');
            } catch (e) {}
        }
        try {
            localStorage.setItem('site-theme', name);
        } catch (e) {}
        // update aria state if toggle exists
        if (themeToggle) themeToggle.setAttribute('aria-pressed', name === 'dark' ? 'true' : 'false');
        // debug
        try {
            console.debug('Theme set to', name, 'html attr:', document.documentElement.getAttribute('data-theme'));
        } catch (e) {}
    }

    function getTheme() {
        try {
            return localStorage.getItem('site-theme');
        } catch (e) {
            return null;
        }
    }

    var stored = getTheme();
    if (stored) {
        setTheme(stored);
    } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        // Respect system preference when no explicit stored value
        setTheme('dark');
    }

    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            var current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            var next = current === 'dark' ? 'light' : 'dark';
            setTheme(next);
        });
    }
});