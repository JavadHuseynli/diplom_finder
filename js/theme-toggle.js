// Global Dark/Light Theme Toggle
(function() {
    'use strict';

    // Check for saved theme preference or default to light mode
    const currentTheme = localStorage.getItem('theme') || 'light';

    // Apply theme immediately to prevent flash
    if (currentTheme === 'dark') {
        document.documentElement.classList.add('dark-mode');
        if (document.body) {
            document.body.classList.add('dark-mode');
        }
    }

    // Wait for DOM to be ready
    document.addEventListener('DOMContentLoaded', function() {
        // Apply theme to body
        if (currentTheme === 'dark') {
            document.body.classList.add('dark-mode');
        }

        // Update theme icon if it exists
        const themeIcon = document.getElementById('themeIcon');
        if (themeIcon) {
            themeIcon.className = currentTheme === 'dark' ? 'ri-sun-line' : 'ri-moon-line';
        }
    });
})();

// Toggle theme function
function toggleTheme() {
    document.body.classList.toggle('dark-mode');
    document.documentElement.classList.toggle('dark-mode');

    // Update icon
    const themeIcon = document.getElementById('themeIcon');
    if (themeIcon) {
        if (document.body.classList.contains('dark-mode')) {
            themeIcon.className = 'ri-sun-line';
            localStorage.setItem('theme', 'dark');
        } else {
            themeIcon.className = 'ri-moon-line';
            localStorage.setItem('theme', 'light');
        }
    }
}
