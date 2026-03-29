document.addEventListener('DOMContentLoaded', () => {

    // ----- Burger Menu Toggle -----
    const burgerBtn = document.getElementById('burger-menu');
    const navLinks  = document.getElementById('nav-links');
    if (burgerBtn && navLinks) {
        burgerBtn.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            burgerBtn.classList.toggle('open');
        });
        // Close menu on nav-link click (mobile)
        navLinks.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', () => {
                navLinks.classList.remove('active');
                burgerBtn.classList.remove('open');
            });
        });
    }

    // ----- Navbar scroll shadow -----
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        const onScroll = () => {
            navbar.classList.toggle('scrolled', window.scrollY > 10);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // ----- Form Validation (client-side enhancement) -----
    document.querySelectorAll('form[data-validate]').forEach(form => {
        form.addEventListener('submit', e => {
            let valid = true;
            form.querySelectorAll('[required]').forEach(input => {
                const errorEl = form.querySelector(`#${input.id}Error`);
                const msg = validate(input);
                if (msg) {
                    valid = false;
                    input.style.borderColor = 'var(--error-color)';
                    if (errorEl) errorEl.textContent = msg;
                } else {
                    input.style.borderColor = '';
                    if (errorEl) errorEl.textContent = '';
                }
            });
            if (!valid) e.preventDefault();
        });
    });

    function validate(input) {
        if (!input.value.trim() && input.required) return 'Ce champ est obligatoire.';
        if (input.type === 'email' && input.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value))
            return 'Adresse email invalide.';
        if (input.type === 'number') {
            const v = parseFloat(input.value);
            if (input.min !== '' && v < parseFloat(input.min)) return `Minimum : ${input.min}`;
            if (input.max !== '' && v > parseFloat(input.max)) return `Maximum : ${input.max}`;
        }
        return null;
    }

    // Real-time validation feedback
    document.querySelectorAll('input[required], textarea[required]').forEach(input => {
        input.addEventListener('blur', () => {
            const msg = validate(input);
            const errorEl = input.parentNode.querySelector('.error-msg');
            if (msg) {
                input.style.borderColor = 'var(--error-color)';
                if (errorEl) errorEl.textContent = msg;
            } else {
                input.style.borderColor = '';
                if (errorEl) errorEl.textContent = '';
            }
        });
        input.addEventListener('input', () => {
            if (input.style.borderColor === 'var(--error-color)') {
                const msg = validate(input);
                if (!msg) {
                    input.style.borderColor = '';
                    const errorEl = input.parentNode.querySelector('.error-msg');
                    if (errorEl) errorEl.textContent = '';
                }
            }
        });
    });

    // ----- File Input Validation -----
    document.querySelectorAll('input[type="file"]').forEach(input => {
        const label = input.closest('.input-group')?.querySelector('label');
        const originalLabel = label ? label.textContent : '';
        input.addEventListener('change', function () {
            if (!this.files.length) return;
            const file = this.files[0];
            if (file.size > 5 * 1024 * 1024) {
                showFileError(this, 'Fichier trop volumineux (max 5 MB).');
                this.value = '';
                return;
            }
            if (file.type !== 'application/pdf') {
                showFileError(this, 'Seul le format PDF est autorisé.');
                this.value = '';
                return;
            }
            // Show filename
            if (label) label.textContent = `${originalLabel} — ${file.name}`;
        });
    });

    function showFileError(input, msg) {
        let errEl = input.parentNode.querySelector('.error-msg');
        if (!errEl) {
            errEl = document.createElement('span');
            errEl.className = 'error-msg';
            input.parentNode.appendChild(errEl);
        }
        errEl.textContent = msg;
        input.style.borderColor = 'var(--error-color)';
    }

    // ----- Delete Confirmation -----
    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', e => {
            const msg = form.dataset.confirm || 'Êtes-vous sûr de vouloir supprimer cet élément ?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

    // ----- Auto-dismiss alerts -----
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // ----- Active nav link highlight -----
    const currentPath = window.location.pathname;
    document.querySelectorAll('.nav-links a:not(.btn)').forEach(a => {
        const href = a.getAttribute('href') || '';
        const linkPath = new URL(href, window.location.origin).pathname;
        if (currentPath === linkPath || (linkPath !== '/cesi-stages/public/' && currentPath.startsWith(linkPath))) {
            a.classList.add('nav-active');
        }
    });

    // ----- Star rating input (enterprise evaluation) -----
    const starWrapper = document.querySelector('.star-rating');
    if (starWrapper) {
        const noteInput = document.getElementById('noteInput');
        const stars = starWrapper.querySelectorAll('.star');
        stars.forEach((star, idx) => {
            star.addEventListener('click', () => {
                if (noteInput) noteInput.value = idx + 1;
                stars.forEach((s, i) => s.classList.toggle('active', i <= idx));
            });
            star.addEventListener('mouseenter', () => {
                stars.forEach((s, i) => s.classList.toggle('hovered', i <= idx));
            });
        });
        starWrapper.addEventListener('mouseleave', () => {
            stars.forEach(s => s.classList.remove('hovered'));
        });
    }

});
