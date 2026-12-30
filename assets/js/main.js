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

    // 5. Pre-select product/service from URL query params (works on both PHP & static Vercel builds)
    const urlParams = new URLSearchParams(window.location.search);
    const paramProduct = urlParams.get('product');
    const paramService = urlParams.get('service');
    if (paramProduct) {
        const elSelect = document.getElementById('contactElevator');
        if (elSelect) {
            Array.from(elSelect.options).forEach(opt => {
                if (opt.value.toLowerCase() === paramProduct.toLowerCase()) opt.selected = true;
            });
        }
    }
    if (paramService) {
        const svcSelect = document.getElementById('contactService');
        if (svcSelect) {
            Array.from(svcSelect.options).forEach(opt => {
                if (opt.value.toLowerCase() === paramService.toLowerCase()) opt.selected = true;
            });
        }
    }

    // 6. Bootstrap custom client-side validation + graceful static-host WhatsApp inquiry handler
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                form.classList.add('was-validated');
                return;
            }
            form.classList.add('was-validated');

            if (form.getAttribute('data-static-form') === 'true') {
                event.preventDefault();
                const fd = new FormData(form);
                const name = (fd.get('name') || '').toString().trim();
                const phone = (fd.get('phone') || '').toString().trim();
                const location = (fd.get('location') || '').toString().trim();
                const service = (fd.get('service_type') || 'Elevator Inquiry').toString().trim();
                const elevator = (fd.get('elevator_type') || '').toString().trim();
                const floors = (fd.get('floors') || '').toString().trim();
                const message = (fd.get('message') || '').toString().trim();

                const waLines = [
                    'Hello Honey Best Elevators,',
                    `Name: ${name}`,
                    `Phone: ${phone}`,
                    `Location: ${location}`,
                    `Service: ${service}`,
                    elevator ? `Elevator Type: ${elevator}` : '',
                    floors ? `Floors: ${floors}` : '',
                    message ? `Details: ${message}` : ''
                ].filter(Boolean).join('\n');

                const waUrl = 'https://wa.me/919441847747?text=' + encodeURIComponent(waLines);
                const refId = 'HBE-' + Math.floor(100000 + Math.random() * 900000);

                const notice = document.createElement('div');
                notice.className = 'alert alert-success border-0 rounded-4 p-4 mb-0';
                notice.innerHTML = `
                    <h5 class="fw-bold mb-2"><i class="bi bi-check-circle-fill me-2"></i>Inquiry Ready to Send!</h5>
                    <p class="small mb-3">Thank you, <strong>${name.replace(/[<>&"']/g, '')}</strong> (Ref: <strong>${refId}</strong>). Tap below to send your lift details directly to our Srinagar Colony, Vijayawada team on WhatsApp or call us now.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="${waUrl}" target="_blank" rel="noopener" class="btn btn-success btn-sm fw-semibold">
                            <i class="bi bi-whatsapp me-1"></i> Send Details on WhatsApp
                        </a>
                        <a href="tel:+919441847747" class="btn btn-outline-success btn-sm fw-semibold">
                            <i class="bi bi-telephone-fill me-1"></i> Call +91 94418 47747
                        </a>
                    </div>
                `;
                form.replaceWith(notice);
            }
        }, false);
    });
});
