/**
 * Honey Best Elevators — Main Interactive Scripts
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Navbar scroll elevation
    const navbar = document.getElementById('mainNavbar');
    const toggleNavbarScroll = () => {
        if (!navbar) return;
        navbar.classList.toggle('scrolled', window.scrollY > 24);
    };
    toggleNavbarScroll();
    window.addEventListener('scroll', toggleNavbarScroll, { passive: true });

    // 2. Scroll reveal animations
    const revealEls = document.querySelectorAll('.hb-reveal');
    if ('IntersectionObserver' in window && revealEls.length > 0) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        revealEls.forEach(el => observer.observe(el));
    } else {
        revealEls.forEach(el => el.classList.add('visible'));
    }

    // 3. Projects category filter (projects.php)
    const filterButtons = document.querySelectorAll('[data-project-filter]');
    const projectItems = document.querySelectorAll('[data-project-category]');
    if (filterButtons.length > 0 && projectItems.length > 0) {
        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-project-filter');
                filterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                projectItems.forEach(item => {
                    const cat = item.getAttribute('data-project-category');
                    if (target === 'all' || cat === target) {
                        item.classList.remove('d-none');
                    } else {
                        item.classList.add('d-none');
                    }
                });
            });
        });
    }

    // 4. Project Lightbox Modal population (projects.php)
    const lightboxModal = document.getElementById('projectLightboxModal');
    if (lightboxModal) {
        lightboxModal.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            if (!trigger) return;
            lightboxModal.querySelector('#lightboxTitle').textContent = trigger.getAttribute('data-title') || '';
            lightboxModal.querySelector('#lightboxLocality').textContent = trigger.getAttribute('data-locality') || '';
            lightboxModal.querySelector('#lightboxSpecs').textContent = trigger.getAttribute('data-specs') || '';
            lightboxModal.querySelector('#lightboxImg').setAttribute('src', trigger.getAttribute('data-image') || '');
            lightboxModal.querySelector('#lightboxImg').setAttribute('alt', trigger.getAttribute('data-title') || 'Project photo');
        });
    }

    // 5. Bootstrap custom client-side validation
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
});
