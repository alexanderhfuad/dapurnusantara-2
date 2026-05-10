document.addEventListener('DOMContentLoaded', () => {
    const htmlElement = document.documentElement;
    const navbar = document.querySelector('.navbar');
    const navbarMenu = document.querySelector('.navbar-menu');
    const hamburger = document.querySelector('.hamburger');
    const themeToggle = document.getElementById('themeToggle');
    const backToTopButton = document.querySelector('.back-to-top');
    const navLinks = document.querySelectorAll('.nav-links a[href^="#"]');
    const sections = document.querySelectorAll('section[id]');
    const tabButtons = document.querySelectorAll('.tab-btn');
    const menuTabs = document.querySelectorAll('.menu-tab');
    const revealElements = document.querySelectorAll('[data-reveal]');
    const floatElements = document.querySelectorAll('[data-float]');
    const contactForm = document.getElementById('contactForm');
    const formMessage = document.getElementById('formMessage');

    const savedTheme = localStorage.getItem('theme') || 'light';
    if (savedTheme === 'dark') {
        htmlElement.classList.add('dark-mode');
    }
    updateThemeIcon();

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            htmlElement.classList.toggle('dark-mode');
            localStorage.setItem('theme', htmlElement.classList.contains('dark-mode') ? 'dark' : 'light');
            updateThemeIcon();
        });
    }

    function updateThemeIcon() {
        if (!themeToggle) {
            return;
        }

        const isDark = htmlElement.classList.contains('dark-mode');
        const isIndonesian = htmlElement.lang === 'id';
        themeToggle.innerHTML = isDark
            ? `<i class="fas fa-sun"></i><span>${isIndonesian ? 'Mode Terang' : 'Light Mode'}</span>`
            : `<i class="fas fa-moon"></i><span>${isIndonesian ? 'Mode Gelap' : 'Dark Mode'}</span>`;
    }

    window.changeLanguage = (lang) => {
        window.location.href = `/lang/${lang}`;
    };

    if (hamburger && navbarMenu) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navbarMenu.classList.toggle('active');
        });

        document.addEventListener('click', (event) => {
            const isInsideMenu = navbarMenu.contains(event.target);
            const isHamburger = hamburger.contains(event.target);

            if (!isInsideMenu && !isHamburger) {
                hamburger.classList.remove('active');
                navbarMenu.classList.remove('active');
            }
        });
    }

    navLinks.forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();

            const targetId = link.getAttribute('href');
            const targetSection = document.querySelector(targetId);
            if (!targetSection) {
                return;
            }

            const offset = navbar?.offsetHeight || 90;
            const top = targetSection.getBoundingClientRect().top + window.scrollY - offset - 14;

            window.scrollTo({
                top,
                behavior: 'smooth'
            });

            hamburger?.classList.remove('active');
            navbarMenu?.classList.remove('active');
        });
    });

    function updateScrolledState() {
        const scrolled = window.scrollY > 24;
        navbar?.classList.toggle('scrolled', scrolled);
        backToTopButton?.classList.toggle('show', window.scrollY > 420);
    }

    function updateActiveNavLink() {
        const offset = (navbar?.offsetHeight || 90) + 40;
        let currentId = '';

        sections.forEach((section) => {
            const top = section.offsetTop - offset;
            const bottom = top + section.offsetHeight;

            if (window.scrollY >= top && window.scrollY < bottom) {
                currentId = section.id;
            }
        });

        navLinks.forEach((link) => {
            const isActive = link.getAttribute('href') === `#${currentId}`;
            link.classList.toggle('active', isActive);
        });
    }

    backToTopButton?.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    tabButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const tabId = button.dataset.tab;

            tabButtons.forEach((tabButton) => tabButton.classList.remove('active'));
            menuTabs.forEach((tabPanel) => tabPanel.classList.remove('active'));

            button.classList.add('active');
            document.getElementById(tabId)?.classList.add('active');
        });
    });

    if (contactForm) {
        contactForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const btnText = submitBtn?.querySelector('.btn-text');
            const btnLoading = submitBtn?.querySelector('.btn-loading');
            const isIndonesian = htmlElement.lang === 'id';

            if (submitBtn) {
                submitBtn.disabled = true;
            }
            if (btnText) {
                btnText.style.display = 'none';
            }
            if (btnLoading) {
                btnLoading.style.display = 'inline-flex';
            }

            try {
                const response = await fetch('/contact', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: new FormData(contactForm)
                });

                const result = await response.json();
                showFormMessage(result.success, result.message);

                if (result.success) {
                    contactForm.reset();
                }
            } catch (error) {
                showFormMessage(false, isIndonesian ? 'Terjadi kesalahan. Silakan coba lagi.' : 'Something went wrong. Please try again.');
                console.error('Contact form error:', error);
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                }
                if (btnText) {
                    btnText.style.display = 'inline-flex';
                }
                if (btnLoading) {
                    btnLoading.style.display = 'none';
                }
            }
        });
    }

    function showFormMessage(isSuccess, message) {
        if (!formMessage) {
            return;
        }

        formMessage.className = `form-message ${isSuccess ? 'success' : 'error'}`;
        formMessage.textContent = message;
        formMessage.style.display = 'block';

        window.setTimeout(() => {
            formMessage.style.display = 'none';
        }, 5000);
    }

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                revealObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.15,
        rootMargin: '0px 0px -40px 0px'
    });

    revealElements.forEach((element) => revealObserver.observe(element));

    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        window.addEventListener('mousemove', (event) => {
            const x = (event.clientX / window.innerWidth - 0.5) * 16;
            const y = (event.clientY / window.innerHeight - 0.5) * 16;

            floatElements.forEach((element, index) => {
                const depth = (index + 1) * 0.16;
                element.style.transform = `translate3d(${x * depth}px, ${y * depth}px, 0)`;
            });
        });
    }

    let ticking = false;
    window.addEventListener('scroll', () => {
        if (ticking) {
            return;
        }

        window.requestAnimationFrame(() => {
            updateScrolledState();
            updateActiveNavLink();
            ticking = false;
        });

        ticking = true;
    });

    updateScrolledState();
    updateActiveNavLink();
});
