document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('[data-nav-toggle]');
    const menu = document.getElementById('site-menu');

    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            const isOpen = !menu.classList.contains('hidden');
            menu.classList.toggle('hidden', isOpen);
            toggle.setAttribute('aria-expanded', String(!isOpen));
            toggle.querySelector('i')?.classList.toggle('fa-xmark', !isOpen);
            toggle.querySelector('i')?.classList.toggle('fa-bars', isOpen);
        });

        menu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    menu.classList.add('hidden');
                    toggle.setAttribute('aria-expanded', 'false');
                    toggle.querySelector('i')?.classList.add('fa-bars');
                    toggle.querySelector('i')?.classList.remove('fa-xmark');
                }
            });
        });
    }

    document.querySelectorAll('[data-accordion]').forEach((accordion) => {
        accordion.querySelectorAll('.faq-trigger').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const content = trigger.nextElementSibling;
                const isOpen = trigger.getAttribute('aria-expanded') === 'true';

                accordion.querySelectorAll('.faq-trigger').forEach((item) => {
                    item.setAttribute('aria-expanded', 'false');
                    item.nextElementSibling?.classList.add('hidden');
                });

                if (!isOpen && content) {
                    trigger.setAttribute('aria-expanded', 'true');
                    content.classList.remove('hidden');
                }
            });
        });
    });
});
