/**
 * Initialize all interactive features once the DOM is fully loaded.
 */
document.addEventListener('DOMContentLoaded', () => {
    // Initialize mobile menu toggle
    initializeMenuToggle();

    // Auto-open register form if URL contains ?action=register
    if (window.location.search.includes('action=register')) {
        toggleAuth('register');
    }
});

/**
 * Sets up the mobile menu toggle functionality.
 */
function initializeMenuToggle() {
    // DOM Elements
    const menuBtn = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');
    const menuOverlay = document.querySelector('.menu-overlay');

    // Safety check: Ensure all required elements exist
    if (!menuBtn || !navLinks || !menuOverlay) {
        console.warn('Navigation elements missing.');
        return;
    }

    // Initialize ARIA attributes
    menuBtn.setAttribute('aria-expanded', 'false');
    menuBtn.setAttribute('aria-label', 'Open navigation menu');

    // Toggle menu on button click
    menuBtn.addEventListener('click', () => {
        const isOpen = navLinks.classList.toggle('active');
        menuOverlay.classList.toggle('active', isOpen);
        menuBtn.classList.toggle('active', isOpen);
        menuBtn.setAttribute('aria-expanded', isOpen);
        menuBtn.setAttribute('aria-label', isOpen ? 'Close navigation menu' : 'Open navigation menu');
    });

    // Close menu on overlay click or nav link click
    const closeMenu = () => {
        navLinks.classList.remove('active');
        menuOverlay.classList.remove('active');
        menuBtn.classList.remove('active');
        menuBtn.setAttribute('aria-expanded', 'false');
        menuBtn.setAttribute('aria-label', 'Open navigation menu');
    };

    menuOverlay.addEventListener('click', closeMenu);
    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', closeMenu);
    });
}

/**
 * Toggles between login and register sections.
 * @param {string} action - Either 'login' or 'register' to show the respective section.
 */
window.toggleAuth = function (action) {
    const loginSection = document.getElementById('login-section');
    const registerSection = document.getElementById('register-section');

    // Safety check: Ensure elements exist
    if (!loginSection || !registerSection) {
        console.warn('Login or register section missing.');
        return;
    }

    if (action === 'register') {
        loginSection.style.display = 'none';
        registerSection.style.display = 'block';
    } else {
        registerSection.style.display = 'none';
        loginSection.style.display = 'block';
    }
};

/**
 * Toggles password visibility for a given input field.
 * @param {string} id - The ID of the password input field.
 */
window.togglePassword = function (id) {
    const input = document.getElementById(id);
    const toggleButton = input?.nextElementSibling;

    // Safety check: Ensure elements exist
    if (!input || !toggleButton) {
        console.warn(`Password input or toggle button missing for ID: ${id}`);
        return;
    }

    const icon = toggleButton.querySelector('i');
    if (!icon) {
        console.warn(`Icon element missing in toggle button for ID: ${id}`);
        return;
    }

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
};
