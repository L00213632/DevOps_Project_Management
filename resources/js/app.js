
import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const modals = document.querySelectorAll('.modal-overlay');

    function closeAllModals() {
        modals.forEach(modal => {
            modal.classList.remove('active');
            modal.setAttribute('aria-hidden', 'true');
        });

        document.body.classList.remove('modal-open');
    }

    function openModal(modalId) {
        closeAllModals();

        const modal = document.getElementById(modalId);

        if (!modal) return;

        modal.classList.add('active');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');

        const firstInput = modal.querySelector('input');

        if (firstInput) {
            setTimeout(() => firstInput.focus(), 100);
        }
    }

    document.querySelectorAll('[data-open-modal]').forEach(button => {
        button.addEventListener('click', () => {
            openModal(button.dataset.openModal);
        });
    });

    document.querySelectorAll('[data-switch-modal]').forEach(button => {
        button.addEventListener('click', () => {
            openModal(button.dataset.switchModal);
        });
    });

    document.querySelectorAll('.modal-close').forEach(button => {
        button.addEventListener('click', closeAllModals);
    });

    modals.forEach(modal => {
        modal.addEventListener('click', event => {
            if (event.target === modal) {
                closeAllModals();
            }
        });
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closeAllModals();
        }
    });

    // Mobile navigation
    const mobileMenu = document.getElementById('mobileMenu');
    const mainNav = document.getElementById('mainNav');

    if (mobileMenu && mainNav) {
        mobileMenu.addEventListener('click', () => {
            mainNav.classList.toggle('open');
        });

        mainNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mainNav.classList.remove('open');
            });
        });
    }

    // Front-end demonstration only: backend authentication is not connected.
    const loginForm = document.getElementById('loginForm');

    if (loginForm) {
        loginForm.addEventListener('submit', event => {
            event.preventDefault();

            const message = loginForm.parentElement.querySelector('.form-message');

            message.textContent =
                'The sign-in interface is ready. Backend authentication will be connected separately.';
        });
    }

    const signupForm = document.getElementById('signupForm');

    if (signupForm) {
        signupForm.addEventListener('submit', event => {
            event.preventDefault();

            const message = signupForm.parentElement.querySelector('.form-message');
            const password = document.getElementById('signupPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            if (password !== confirmPassword) {
                message.textContent = 'Your passwords do not match.';
                return;
            }

            message.textContent =
                'The registration interface is ready. Account creation will be connected to the backend separately.';
        });
    }
});
