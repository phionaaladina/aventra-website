const ICONS = {
    menu: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16"/><path d="M4 12h16"/><path d="M4 19h16"/></svg>',
    close: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>',
};

// Mobile navigation
const menu = document.getElementById('mobile-nav');
const toggle = document.getElementById('menu-toggle');

function setMenu(open) {
    menu.hidden = !open;
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
    toggle.innerHTML = open ? ICONS.close : ICONS.menu;
}

toggle.addEventListener('click', () => setMenu(menu.hidden));
menu.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setMenu(false)));

// Programs / Services dropdowns: chevron button toggles for keyboard and touch users
const dropdowns = document.querySelectorAll('.has-dropdown');

function setDropdown(item, open) {
    item.classList.toggle('open', open);
    item.querySelector('.dropdown-toggle').setAttribute('aria-expanded', String(open));
}

dropdowns.forEach((item) => {
    const button = item.querySelector('.dropdown-toggle');
    button.addEventListener('click', () => {
        const open = !item.classList.contains('open');
        dropdowns.forEach((other) => setDropdown(other, false));
        setDropdown(item, open);
    });
    item.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && item.classList.contains('open')) {
            setDropdown(item, false);
            button.focus();
        }
    });
    item.addEventListener('focusout', (event) => {
        if (!item.contains(event.relatedTarget)) setDropdown(item, false);
    });
});

document.addEventListener('click', (event) => {
    dropdowns.forEach((item) => !item.contains(event.target) && setDropdown(item, false));
});

// Shadow under the header once the page scrolls
const header = document.getElementById('site-header');
const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 24);
window.addEventListener('scroll', onScroll, { passive: true });
onScroll();

// Home hero video: pause/play button, and start paused for reduced-motion users
const heroVideo = document.querySelector('.home-hero-video');
const heroToggle = document.getElementById('hero-video-toggle');

if (heroVideo) {
    const setPlaying = (playing) => {
        if (playing) heroVideo.play().catch(() => {});
        else heroVideo.pause();
        heroToggle.classList.toggle('is-paused', !playing);
        heroToggle.setAttribute('aria-label', playing ? 'Pause background video' : 'Play background video');
    };
    heroToggle.addEventListener('click', () => setPlaying(heroVideo.paused));
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) setPlaying(false);
}

// Thin progress bar under the header showing how far down the page you are
const progress = document.querySelector('.scroll-progress');
const onProgress = () => {
    const max = document.documentElement.scrollHeight - window.innerHeight;
    progress.style.transform = `scaleX(${max > 0 ? window.scrollY / max : 0})`;
};
window.addEventListener('scroll', onProgress, { passive: true });
window.addEventListener('resize', onProgress);
onProgress();

// Scroll reveal: elements fade up as they enter the viewport, staggered among siblings.
// Added from JS so content stays visible without JS or with reduced motion.
const REVEAL = [
    '.page-hero-content > *',
    'main .eyebrow',
    'main h2',
    '.card',
    '.soft-panel',
    '.value-pill',
    '.image-frame',
    '.faq details',
    '.offer-list li',
    '.cta-band',
    '.site-footer .wrap > *',
].join(', ');

if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const targets = [...document.querySelectorAll(REVEAL)].filter(
        // Skip the home hero (has its own animation) and anything nested inside another target
        (el) => !el.closest('.rise') && !el.parentElement.closest(REVEAL),
    );

    const revealer = new IntersectionObserver(
        (entries) =>
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                revealer.unobserve(el);
                el.classList.add('is-visible');
                // Drop the reveal classes afterwards so hover transitions run without the delay
                const done = (event) => {
                    if (event.target !== el) return;
                    el.classList.remove('reveal', 'is-visible');
                    el.removeEventListener('transitionend', done);
                };
                el.addEventListener('transitionend', done);
            }),
        { rootMargin: '0px 0px -8% 0px' },
    );

    targets.forEach((el) => {
        const siblings = [...el.parentElement.children].filter((child) => targets.includes(child));
        el.style.setProperty('--reveal-delay', `${Math.min(siblings.indexOf(el), 5) * 90}ms`);
        el.classList.add('reveal');
        revealer.observe(el);
    });
}

// "Enquire about…" links carry the interest to the contact page, which pre-selects it
document.querySelectorAll('.enquiry-link').forEach((a) => {
    const url = new URL(a.href);
    url.searchParams.set('interest', a.dataset.interest);
    url.hash = 'contact-form';
    a.href = url;
});

const interest = document.getElementById('form-interest');
const requested = new URLSearchParams(window.location.search).get('interest');
if (interest && [...interest.options].some((option) => option.value === requested)) {
    interest.value = requested;
}

// Destination cards pre-select the destination in the package form
const destination = document.getElementById('package-destination');
document.querySelectorAll('.destination-cta').forEach((button) =>
    button.addEventListener('click', () => {
        destination.value = button.dataset.destination;
        document.getElementById('package-enquiry').scrollIntoView({ behavior: 'smooth', block: 'start' });
        destination.focus({ preventScroll: true });
    }),
);

// Enquiry forms
const ERROR = 'Your enquiry could not be sent. Please try again or contact Aventra by email or WhatsApp.';

function status(form, message, error = false) {
    const el = form.querySelector('.form-status');
    el.textContent = message;
    el.style.color = error ? '#a02826' : '#146b55';
}

function validate(form) {
    const { phone, email } = form.elements;
    if (!phone.value.trim() && !email.value.trim()) {
        status(form, 'Please enter a phone number or email address.', true);
        phone.focus();
        return false;
    }

    if (form.id === 'package-form') {
        const { adults, children, travellers, departure, return_date: returnDate } = form.elements;
        if (returnDate.value < departure.value) {
            status(form, 'The return date must be on or after the departure date.', true);
            returnDate.focus();
            return false;
        }
        if (Number(adults.value || 0) + Number(children.value || 0) > Number(travellers.value)) {
            status(form, 'Adults and children cannot total more than the number of travellers.', true);
            travellers.focus();
            return false;
        }
    }

    return form.reportValidity();
}

document.querySelectorAll('#contact-form, #package-form').forEach((form) =>
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!validate(form)) return;

        const button = form.querySelector('[type="submit"]');
        button.disabled = true;
        status(form, 'Sending your enquiry…');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: new FormData(form),
            });
            if (!response.ok) throw new Error(response.statusText);
            form.reset();
            status(form, 'Your enquiry has been received. Aventra can follow up with details; this does not confirm availability or a booking.');
        } catch {
            status(form, ERROR, true);
        } finally {
            button.disabled = false;
        }
    }),
);
