// Navigation mobile + révélation au scroll

document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('nav-toggle');
    const mobile = document.getElementById('nav-mobile');

    if (toggle && mobile) {
        toggle.addEventListener('click', () => {
            const isOpen = !mobile.classList.contains('hidden');
            mobile.classList.toggle('hidden', isOpen);
            toggle.setAttribute('aria-expanded', String(!isOpen));
            toggle.setAttribute('aria-label', isOpen ? toggle.dataset.labelOpen : toggle.dataset.labelClose);
        });

        mobile.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobile.classList.add('hidden');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.setAttribute('aria-label', toggle.dataset.labelOpen);
            });
        });
    }

    // Sélecteur de langue : la pastille glisse vers la langue choisie, puis la page change.
    document.querySelectorAll('.lang-switch a[data-lang-index]').forEach((link) => {
        link.addEventListener('click', (event) => {
            if (link.hasAttribute('aria-current') || event.metaKey || event.ctrlKey || event.shiftKey || event.button !== 0) {
                return;
            }
            event.preventDefault();
            const group = link.closest('.lang-switch');
            group.style.setProperty('--lang-index', link.dataset.langIndex);
            group.querySelectorAll('a').forEach((other) => {
                other.classList.toggle('text-white', other === link);
                other.classList.toggle('text-muted', other !== link);
            });
            const delay = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 200;
            setTimeout(() => { window.location.href = link.href; }, delay);
        });
    });

    const revealElements = document.querySelectorAll('.reveal');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!reduceMotion && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });
        revealElements.forEach((element) => observer.observe(element));
    } else {
        revealElements.forEach((element) => element.classList.add('is-visible'));
    }
});
