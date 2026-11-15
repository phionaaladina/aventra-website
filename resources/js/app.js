import { suggest } from './places';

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
    document.getElementById('site-header').classList.toggle('menu-open', open);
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

// Thin progress bar under the header showing how far down the page you are
const progress = document.querySelector('.scroll-progress');
const onProgress = () => {
    const max = document.documentElement.scrollHeight - window.innerHeight;
    progress.style.transform = `scaleX(${max > 0 ? window.scrollY / max : 0})`;
};
window.addEventListener('scroll', onProgress, { passive: true });
window.addEventListener('resize', onProgress);
onProgress();


const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Background videos play only while on screen, so several never download or decode at once.
// Reduced-motion and data-saver visitors keep the still poster image.
const backgroundVideos = document.querySelectorAll('[data-bg-video]');
if (prefersReducedMotion || navigator.connection?.saveData) {
    backgroundVideos.forEach((video) => video.pause());
} else {
    const videoWatcher = new IntersectionObserver(
        (entries) =>
            entries.forEach(({ target, isIntersecting }) => {
                if (isIntersecting) target.play().catch(() => {});
                else target.pause();
            }),
        { threshold: 0.15 },
    );
    backgroundVideos.forEach((video) => videoWatcher.observe(video));
}

// Scroll reveal: text and images fade, slide or rise into view as they enter the viewport,
// staggered among siblings. Added from JS so content stays visible without JS or with reduced motion.
const REVEAL = [
    '.page-hero-content > *',
    'main .eyebrow',
    'main h2',
    'main .wrap > .body-copy',
    'main .wrap > h3',
    '.card',
    '.soft-panel',
    '.value-pill',
    '.image-frame',
    '.spotlight-collage',
    '.programme-tile',
    '.animal-item',
    '.faq details',
    '.offer-list li',
    '.cta-band',
    '.photo-banner-content > *',
    '.airline-grid',
    '.site-footer .wrap > *',
].join(', ');

// Splits a plain-text heading into words so they can rise in one after another
function splitWords(heading) {
    const words = heading.textContent.trim().split(/\s+/);
    heading.setAttribute('aria-label', heading.textContent.trim());
    heading.textContent = '';
    words.forEach((word, i) => {
        const span = document.createElement('span');
        span.className = 'word';
        span.setAttribute('aria-hidden', 'true');
        span.style.setProperty('--i', i);
        span.textContent = word;
        heading.append(span, i < words.length - 1 ? ' ' : '');
    });
}

if (!prefersReducedMotion) {
    const targets = [...document.querySelectorAll(REVEAL)].filter(
        // Skip the home hero (has its own animation), pop-up forms and anything nested inside another target
        (el) => !el.closest('.rise, dialog') && !el.parentElement.closest(REVEAL),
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
                    el.classList.remove('reveal', 'is-visible', 'reveal-left', 'reveal-right');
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

        if (el.matches('.image-frame')) {
            // Pictures slide in from the side they sit on
            el.classList.add(el.parentElement.firstElementChild === el ? 'reveal-left' : 'reveal-right');
        } else if (el.matches('h2') && el.children.length === 0) {
            el.classList.add('reveal-words');
            splitWords(el);
        }

        revealer.observe(el);
    });
}

// Without JS, "Enquire about…" links go to the contact page, which pre-selects the interest
document.querySelectorAll('.enquiry-link').forEach((a) => {
    const url = new URL(a.href);
    url.searchParams.set('interest', a.dataset.interest);
    url.hash = 'contact';
    a.href = url;
});

const contactInterest = document.getElementById('contact-interest');
const requestedInterest = new URLSearchParams(window.location.search).get('interest');
if (contactInterest && [...contactInterest.options].some((option) => option.value === requestedInterest)) {
    contactInterest.value = requestedInterest;
}

// Destination search: suggestions appear as the client types
const PLACE_ICONS = {
    plane: '<path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>',
    flag: '<path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><path d="M4 22v-7"/>',
    pin: '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
    star: '<path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"/>',
};

function setupPlaceField(input) {
    const list = document.getElementById(input.getAttribute('aria-controls'));
    let options = [];
    let active = -1;
    let controller = null;
    let timer = null;

    const setActive = (index) => {
        active = index;
        [...list.children].forEach((li, i) => li.setAttribute('aria-selected', String(i === index)));
        const current = list.children[index];
        if (current) {
            input.setAttribute('aria-activedescendant', current.id);
            current.scrollIntoView({ block: 'nearest' });
        } else {
            input.removeAttribute('aria-activedescendant');
        }
    };

    const close = () => {
        list.hidden = true;
        input.setAttribute('aria-expanded', 'false');
        setActive(-1);
    };

    const choose = (option) => {
        input.value = option.value;
        close();
        input.dispatchEvent(new Event('change', { bubbles: true }));
    };

    const render = (next) => {
        options = next;
        list.replaceChildren(
            ...next.map((option, i) => {
                const li = document.createElement('li');
                li.id = `${list.id}-${i}`;
                li.role = 'option';
                li.className = 'place-option';
                li.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${PLACE_ICONS[option.icon] ?? PLACE_ICONS.pin}</svg><span><strong></strong><small></small></span>`;
                li.querySelector('strong').textContent = option.label;
                li.querySelector('small').textContent = option.detail;
                li.addEventListener('mousedown', (event) => event.preventDefault()); // keep focus in the input
                li.addEventListener('click', () => choose(option));
                return li;
            }),
        );
        list.hidden = next.length === 0;
        input.setAttribute('aria-expanded', String(next.length > 0));
        setActive(-1);
    };

    const update = () => {
        clearTimeout(timer);
        controller?.abort();
        const query = input.value;
        const { now, later } = suggest(input.dataset.places, query);
        render(now);
        if (!later) return;

        // Worldwide lookup, debounced while typing
        timer = setTimeout(() => {
            controller = new AbortController();
            later(controller.signal)
                .then((results) => input.value === query && document.activeElement === input && render(results))
                .catch(() => {}); // offline or aborted: the instant suggestions remain
        }, 250);
    };

    input.addEventListener('input', update);
    input.addEventListener('focus', () => {
        // Trip form shows the featured packages straight away
        if (input.dataset.places === 'trips' && !input.value) update();
    });
    input.addEventListener('blur', close);
    input.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            if (list.hidden) return update();
            const step = event.key === 'ArrowDown' ? 1 : -1;
            setActive((active + step + options.length) % options.length);
        } else if (event.key === 'Enter' && !list.hidden && active >= 0) {
            event.preventDefault();
            choose(options[active]);
        } else if (event.key === 'Escape' && !list.hidden) {
            event.stopPropagation(); // don't close the pop-up as well
            event.preventDefault();
            close();
        }
    });
}

document.querySelectorAll('[data-places]').forEach(setupPlaceField);

// Number pickers (− / + buttons)
document.querySelectorAll('.stepper').forEach((stepper) => {
    const input = stepper.querySelector('input');
    const [less, more] = stepper.querySelectorAll('[data-step]');
    const sync = () => {
        less.disabled = Number(input.value) <= Number(input.min);
        more.disabled = Number(input.value) >= Number(input.max);
    };
    stepper.addEventListener('click', (event) => {
        const button = event.target.closest('[data-step]');
        if (!button) return;
        const value = Number(input.value) + Number(button.dataset.step);
        input.value = Math.min(Number(input.max), Math.max(Number(input.min), value));
        input.dispatchEvent(new Event('change', { bubbles: true }));
        sync();
    });
    input.form?.addEventListener('reset', () => setTimeout(sync));
    sync();
});

// Fields that only apply to some choices, e.g. no return date for one-way flights
function syncConditionalFields(form) {
    form.querySelectorAll('[data-hide-when]').forEach((wrapper) => {
        const [name, value] = wrapper.dataset.hideWhen.split('=');
        const hide = form.elements[name]?.value === value;
        wrapper.hidden = hide;
        wrapper.querySelectorAll('input, select, textarea').forEach((field) => (field.disabled = hide));
    });
}

// Dates can't be in the past, and the return / check-out date can't be before the start
const DATE_PAIRS = [
    ['departure', 'return_date'],
    ['check_in', 'check_out'],
];
const today = new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10);

document.querySelectorAll('.enquiry-form').forEach((form) => {
    form.querySelectorAll('input[type="date"]').forEach((input) => (input.min = today));
    form.addEventListener('change', (event) => {
        syncConditionalFields(form);
        DATE_PAIRS.forEach(([start, end]) => {
            if (event.target.name === start && form.elements[end]) {
                form.elements[end].min = event.target.value || today;
            }
        });
    });
    form.addEventListener('reset', () => setTimeout(() => syncConditionalFields(form)));
    syncConditionalFields(form);
});

// Enquiry pop-ups: any element with data-enquiry="<type>" opens the matching form.
// data-interest, data-destination and data-kind pre-fill it.
function openEnquiry(dialog, { interest, destination, kind }) {
    const form = dialog.querySelector('form');
    form.querySelector('.form-status').textContent = '';

    const interestField = form.elements.interest;
    if (interestField && interest) interestField.value = interest;
    if (form.elements.kind) form.elements.kind.value = kind ?? '';
    if (destination && form.elements.destination) form.elements.destination.value = destination;

    const context = dialog.querySelector('.enquiry-modal-context');
    const label = [kind ?? interest, destination].filter(Boolean).join(' · ');
    context.textContent = label;
    context.hidden = !label;

    dialog.showModal();
}

document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-enquiry]');
    if (!trigger) return;
    const dialog = document.getElementById(`enquiry-${trigger.dataset.enquiry}`);
    if (!dialog?.showModal) return; // very old browsers follow the link to the contact page
    event.preventDefault();
    openEnquiry(dialog, trigger.dataset);
});

document.querySelectorAll('.enquiry-modal').forEach((dialog) => {
    dialog.querySelector('[data-close]').addEventListener('click', () => dialog.close());
    // Clicking the dimmed backdrop closes the pop-up
    dialog.addEventListener('click', (event) => event.target === dialog && dialog.close());
});

// Enquiry forms
const ERROR = 'Your enquiry could not be sent. Please try again or contact Aventra by email or WhatsApp.';

function status(form, message, error = false) {
    const el = form.querySelector('.form-status');
    el.textContent = message;
    el.style.color = error ? '#a02826' : '#146b55';
}

function validate(form) {
    const { phone, email, adults, infants } = form.elements;
    if (!phone.value.trim() && !email.value.trim()) {
        status(form, 'Please enter a phone number or email address.', true);
        phone.focus();
        return false;
    }

    for (const [start, end] of DATE_PAIRS) {
        const from = form.elements[start];
        const to = form.elements[end];
        if (from && to && !to.disabled && from.value && to.value && to.value < from.value) {
            status(form, 'The return or check-out date must be on or after the start date.', true);
            to.focus();
            return false;
        }
    }

    if (infants && Number(infants.value) > Number(adults.value)) {
        status(form, 'Each infant needs to travel with an adult.', true);
        return false;
    }

    return form.reportValidity();
}

document.querySelectorAll('.enquiry-form').forEach((form) =>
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
