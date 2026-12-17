import { standardise, suggest } from './places';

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
// Very old phones cannot open the light WebP copies (srcset, see App\Cms\WebPhoto): give them the original photo instead
const useOriginalPhoto = (photo) => photo.removeAttribute('srcset');
document.addEventListener('error', (event) => event.target.matches?.('img[srcset]') && useOriginalPhoto(event.target), true);
document.querySelectorAll('img[srcset]').forEach((photo) => photo.complete && photo.currentSrc && !photo.naturalWidth && useOriginalPhoto(photo));

const progress = document.querySelector('.scroll-progress');
const onProgress = () => {
    const max = document.documentElement.scrollHeight - window.innerHeight;
    progress.style.transform = `scaleX(${max > 0 ? window.scrollY / max : 0})`;
};
window.addEventListener('scroll', onProgress, { passive: true });
window.addEventListener('resize', onProgress);
onProgress();

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Playback speed of a video, as set in the admin ("Adjust … speed" → data-speed). 1 = normal speed, as on the live site.
const videoSpeed = (video) => {
    const speed = Number(video?.dataset.speed);
    return Number.isFinite(speed) && speed > 0 ? speed : 1;
};
const applySpeed = (video) => {
    video.defaultPlaybackRate = videoSpeed(video);
    video.playbackRate = videoSpeed(video);
};
document.querySelectorAll('video[data-speed]').forEach(applySpeed);

// Photos zoomed in the admin ("Adjust position and zoom") are clipped to their own rounded corners (see [data-framed] in app.css)
// Each corner separately, so a photo rounded only at the top (card photos) keeps square bottom corners
document.querySelectorAll('[data-framed]').forEach((element) => {
    const style = getComputedStyle(element);
    element.style.setProperty('--frame-radius-tl', style.borderTopLeftRadius);
    element.style.setProperty('--frame-radius-tr', style.borderTopRightRadius);
    element.style.setProperty('--frame-radius-br', style.borderBottomRightRadius);
    element.style.setProperty('--frame-radius-bl', style.borderBottomLeftRadius);
});

// Home hero slideshow: the slides change on their own every few seconds (Home → Top video banner → "Seconds each headline
// stays on screen", 3.5 by default) for everyone (reduced-motion visitors get
// a plain fade, see app.css). The arrows at the banner's edges step through them and the timer carries on from
// there. Only keyboard focus on the headline buttons pauses it, so keyboard users can reach a button.
document.querySelectorAll('[data-hero-slider]').forEach((slider) => {
    const section = slider.closest('section') ?? slider;
    const slides = [...slider.querySelectorAll('.hero-slide')];
    let current = 0;

    const show = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            const isActive = i === current;
            slide.classList.toggle('is-active', isActive);
            slide.toggleAttribute('aria-hidden', !isActive);
            slide.querySelectorAll('a').forEach((link) => (isActive ? link.removeAttribute('tabindex') : (link.tabIndex = -1)));
        });
        slider.dispatchEvent(new CustomEvent('hero:slide', { detail: { index: current, count: slides.length } }));
    };

    // How long each headline stays, in milliseconds (set in the admin)
    const seconds = Number(slider.dataset.slideSeconds);
    const holdMs = (Number.isFinite(seconds) && seconds > 0 ? seconds : 3.5) * 1000;

    // On a slow connection a headline stays until its own video and the next one's are ready (up to 10 more seconds each
    // time), so no video is skipped
    const isVideoLoading = (index) => {
        const clip = section.querySelector(`[data-slide-video="${index % slides.length}"]`);
        return clip !== null && clip.preload !== 'none' && clip.readyState < HTMLMediaElement.HAVE_FUTURE_DATA && !section.hasAttribute('data-videos-blocked');
    };

    let timer = null;
    const advance = (deadline) => {
        const isWaitingForOwn = isVideoLoading(current);
        if ((isWaitingForOwn || isVideoLoading(current + 1)) && Date.now() < deadline) {
            // A headline whose own video has only just arrived then gets its full time on screen
            timer = setTimeout(() => (isWaitingForOwn && !isVideoLoading(current) ? start() : advance(deadline)), 250);
            return;
        }
        show(current + 1);
        start();
    };
    const start = () => {
        clearTimeout(timer);
        timer = setTimeout(() => advance(Date.now() + 10000), holdMs);
    };

    const step = (by) => {
        show(current + by);
        start();
    };
    section.querySelector('[data-hero-prev]')?.addEventListener('click', () => step(-1));
    section.querySelector('[data-hero-next]')?.addEventListener('click', () => step(1));
    slider.addEventListener('focusin', (event) => event.target.matches(':focus-visible') && clearTimeout(timer));
    slider.addEventListener('focusout', start);
    start();
});

// Home hero video follows the slides: the one video is treated as equal parts (one per slide). When the slide
// changes, the video dips to dark, jumps to that slide's part and plays it on a loop until the next change.
// To use separate clips later, give each slide its own video file instead.
document.querySelectorAll('[data-hero-video]').forEach((video) => {
    const slider = video.closest('section')?.querySelector('[data-hero-slider]');
    if (!slider) {
        return;
    }
    const slideCount = slider.querySelectorAll('.hero-slide').length;
    let segmentIndex = 0;
    applySpeed(video);

    const segmentBounds = () => {
        const length = video.duration / slideCount;
        return [segmentIndex * length, (segmentIndex + 1) * length];
    };

    const jumpToSegment = () => {
        if (!Number.isFinite(video.duration)) {
            return;
        }
        video.classList.add('is-switching');
        window.setTimeout(() => {
            video.currentTime = segmentBounds()[0];
        }, 250);
    };

    video.addEventListener('seeked', () => video.classList.remove('is-switching'));
    // Keep playback inside the current slide's part
    video.addEventListener('timeupdate', () => {
        if (!Number.isFinite(video.duration) || video.classList.contains('is-switching')) {
            return;
        }
        const [start, end] = segmentBounds();
        if (video.currentTime >= end - 0.15 || video.currentTime < start - 0.5) {
            video.currentTime = start;
        }
    });
    slider.addEventListener('hero:slide', (event) => {
        segmentIndex = event.detail.index;
        jumpToSegment();
    });
});

// Headlines with their own video ([data-slide-video="slide number"]): while that headline shows, its clip fades in
// over the main video and plays from the start; the main video pauses underneath. Reduced-motion and data-saver
// visitors keep the still poster.
document.querySelectorAll('[data-hero-slider]').forEach((slider) => {
    const section = slider.closest('section');
    const canPlay = !(prefersReducedMotion || navigator.connection?.saveData);
    const clips = [...section.querySelectorAll('[data-slide-video]')];
    // Visitors who see no video get the still fallback photo instead (the first clip autoplays from the HTML, so stop it)
    if (!canPlay) {
        section.querySelector('[data-hero-still]')?.classList.add('is-shown');
        clips.forEach((clip) => {
            clip.pause();
            clip.classList.remove('is-shown');
        });
    }
    if (!clips.length) {
        return;
    }
    const main = section.querySelector('[data-hero-video]');
    const slideCount = slider.querySelectorAll('.hero-slide').length;
    const clipFor = (index) => clips.find((clip) => Number(clip.dataset.slideVideo) === index);
    let currentIndex = 0;

    // Clips start with preload="none" (except the first), so they don't all download at once and stall each other
    const fetchClip = (clip) => {
        const hasFailed = clip && (clip.error || clip.networkState === HTMLMediaElement.NETWORK_NO_SOURCE);
        if (clip && (clip.preload !== 'auto' || hasFailed)) {
            clip.preload = 'auto';
            clip.load();
        }
    };

    // iPhones ignore preload and only download a video once it is told to play, so the next clip is started out of
    // sight and paused again as soon as it is ready
    const prepareClip = (clip) => {
        fetchClip(clip);
        if (!clip || clip.readyState >= HTMLMediaElement.HAVE_FUTURE_DATA || !clip.paused) {
            return;
        }
        clip.play()
            .then(() => clipFor(currentIndex) !== clip && clip.pause())
            .catch(() => {});
    };

    // A phone in battery-saving mode refuses to start videos by itself: show the still photo until the visitor touches the page
    const onBlocked = (error) => {
        if (error?.name !== 'NotAllowedError' || section.hasAttribute('data-videos-blocked')) {
            return;
        }
        const still = section.querySelector('[data-hero-still]');
        section.setAttribute('data-videos-blocked', '');
        clips.forEach((clip) => clip.classList.remove('is-shown'));
        still?.classList.add('is-shown');
        const retry = () => {
            section.removeAttribute('data-videos-blocked');
            still?.classList.remove('is-shown');
            showClipFor(currentIndex);
        };
        document.addEventListener('touchend', retry, { once: true, passive: true });
    };

    const showClipFor = (index) => {
        currentIndex = index;
        if (!canPlay) {
            return;
        }
        const clip = clipFor(index);
        const hideOthers = () =>
            clips.forEach((other) => {
                if (other !== clip) {
                    other.classList.remove('is-shown');
                    other.pause();
                }
            });

        if (!clip) {
            hideOthers();
            main?.play().catch(() => {});
            return;
        }

        fetchClip(clip);
        applySpeed(clip);
        // The first clip may already be playing (autoplay): carry on rather than jump back to the start
        if (!clip.classList.contains('is-shown') || clip.paused) {
            clip.currentTime = 0;
        }
        // The previous picture stays until this clip is really playing, so the banner never shows a frozen frame
        clip.play()
            .then(() => {
                if (currentIndex !== index) {
                    clip.pause();
                    return;
                }
                clip.classList.add('is-shown');
                hideOthers();
                main?.pause();
                // Now that this clip has its share of the connection, fetch the next headline's clip in the background
                prepareClip(clipFor((index + 1) % slideCount));
            })
            .catch(onBlocked);
    };

    slider.addEventListener('hero:slide', (event) => showClipFor(event.detail.index));
    showClipFor(0);
});

// Headlines with a photo card ([data-slide-photo="slide number"]): while that headline shows, the card fades in
// where the flight card sits on wide screens, and the flight card steps aside until the next headline
document.querySelectorAll('[data-hero-slider]').forEach((slider) => {
    const section = slider.closest('section');
    const photos = [...section.querySelectorAll('[data-slide-photo]')];
    const side = section.querySelector('[data-hero-side]');
    if (!photos.length || !side) {
        return;
    }
    const showPhotoFor = (index) => {
        let hasPhoto = false;
        photos.forEach((photo) => {
            const isCurrent = Number(photo.dataset.slidePhoto) === index;
            hasPhoto ||= isCurrent;
            photo.classList.toggle('is-shown', isCurrent);
            photo.setAttribute('aria-hidden', String(!isCurrent));
        });
        side.classList.toggle('has-photo', hasPhoto);
    };

    slider.addEventListener('hero:slide', (event) => showPhotoFor(event.detail.index));
    showPhotoFor(0);
});

// Image swap: [data-img-swap] holds a photo with one or more photos (.img-swap-alt) stacked on it. While on screen they
// play as a slideshow on their own, moving on every 3.5 seconds and looping back to the first (no hover needed).
// It is only a fade, so it runs for everyone.
document.querySelectorAll('[data-img-swap]').forEach((holder) => {
    const alternates = [...holder.querySelectorAll('.img-swap-alt')];
    const first = holder.querySelector('img:not(.img-swap-alt):not(.spotlight-inset)') ?? holder.querySelector('video');
    let shownIndex = 0;
    const swap = () => {
        shownIndex = (shownIndex + 1) % (alternates.length + 1);
        alternates.forEach((photo, index) => {
            photo.classList.toggle('is-shown', index + 1 === shownIndex);
            photo.toggleAttribute('aria-hidden', index + 1 !== shownIndex);
        });
        first?.toggleAttribute('aria-hidden', shownIndex !== 0);
    };
    alternates.forEach((photo) => photo.setAttribute('aria-hidden', 'true'));

    let timer = null;
    let isOnScreen = false;
    const start = () => {
        clearInterval(timer);
        if (isOnScreen) timer = setInterval(swap, 3500);
    };

    new IntersectionObserver(([entry]) => {
        isOnScreen = entry.isIntersecting;
        isOnScreen ? start() : clearInterval(timer);
    }).observe(holder);
});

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
    // Start downloading a little before the video scrolls into view, so it is already playing when it arrives
    const videoFetcher = new IntersectionObserver(
        (entries) =>
            entries.forEach(({ target, isIntersecting }) => {
                if (!isIntersecting) return;
                videoFetcher.unobserve(target);
                if (target.preload !== 'auto') {
                    target.preload = 'auto';
                    target.load();
                }
            }),
        { rootMargin: '800px 0px' },
    );
    backgroundVideos.forEach((video) => {
        videoFetcher.observe(video);
        videoWatcher.observe(video);
    });
}

// Scroll reveal: as each item scrolls into view it animates in with an effect suited to it
// (rise, zoom, pop, slide, wipe). Items arriving together are staggered, so single-column phone
// layouts reveal one by one without waiting. Added from JS, so content stays visible without JS or with reduced motion.
const REVEAL_EFFECTS = [
    ['.page-hero-content > *', 'reveal-rise'],
    ['main .eyebrow', 'reveal-eyebrow'],
    ['main h1, main h2', 'reveal-words'],
    ['main .body-copy', 'reveal-rise'],
    ['main .wrap > h3', 'reveal-rise'],
    ['.card, .programme-tile, .destination-card, .trip-tile', 'reveal-zoom'],
    ['.offer-panel, .intern-panel', 'reveal-zoom'],
    ['.package-number', 'reveal-drop'],
    ['.package-text > *', 'reveal-rise'],
    ['.soft-panel, .cta-band, .explore-banner, .trip-notes', 'reveal-zoom'],
    ['.value-pill, .animal-item', 'reveal-pop'],
    ['.image-frame', 'reveal-side'],
    ['.spotlight-collage', 'reveal-collage'],
    ['.offer-list li, .spotlight-list li, .gorilla-list li, .contact-details > *', 'reveal-slide'],
    ['main .btn, main .view-all-link', 'reveal-pop'],
    ['.faq details', 'reveal-rise'],
    ['.photo-banner-content > *', 'reveal-rise'],
    ['.cta-split-content > *', 'reveal-rise'],
    ['.welcome-hero-text > *', 'reveal-rise'],
    ['.airline-grid', 'reveal-logos'],
    ['.site-footer > .wrap > *', 'reveal-rise'],
];
const REVEAL = REVEAL_EFFECTS.map(([selector]) => selector).join(', ');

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

    // Shows an element: it animates in, then settles into its natural state so hover effects work normally
    const settleHandlers = new WeakMap();
    const show = (el, delay = 0) => {
        el.style.setProperty('--reveal-delay', `${delay}ms`);
        el.classList.add('is-visible');
        const settle = (event) => {
            // Only the element's own transition counts (not a child's, nor its ::before decoration)
            if (event.target !== el || event.pseudoElement) return;
            el.removeEventListener('transitionend', settle);
            settleHandlers.delete(el);
            el.classList.remove('reveal', 'is-visible', el.dataset.reveal);
        };
        settleHandlers.set(el, settle);
        el.addEventListener('transitionend', settle);
    };

    // Hides an element again once it is fully off screen, so it animates in every time it comes back (up or down)
    const reset = (el) => {
        const pendingSettle = settleHandlers.get(el);
        if (pendingSettle) {
            el.removeEventListener('transitionend', pendingSettle);
            settleHandlers.delete(el);
        }
        el.classList.remove('is-visible');
        el.classList.add('reveal', el.dataset.reveal);
    };

    const revealer = new IntersectionObserver(
        (entries) =>
            entries
                .filter((entry) => entry.isIntersecting)
                .forEach(({ target }, order) => show(target, Math.min(order, 6) * 60)),
        { rootMargin: '0px 0px -6% 0px' },
    );
    const resetter = new IntersectionObserver((entries) =>
        entries.forEach(({ target, isIntersecting }) => {
            if (isIntersecting) return;
            // Re-check the live position: during fast scrolling a stale "left the screen" report can arrive late
            const box = target.getBoundingClientRect();
            if (box.bottom <= 0 || box.top >= window.innerHeight) reset(target);
        }),
    );

    targets.forEach((el) => {
        let effect = REVEAL_EFFECTS.find(([selector]) => el.matches(selector))[1];

        if (effect === 'reveal-words' && el.children.length > 0) effect = 'reveal-rise';
        if (effect === 'reveal-words') splitWords(el);
        if (effect === 'reveal-side') {
            // Pictures slide in from the side they sit on
            effect = el.parentElement.firstElementChild === el ? 'reveal-from-left' : 'reveal-from-right';
        }

        el.dataset.reveal = effect;
        el.classList.add('reveal', effect);
        revealer.observe(el);
        resetter.observe(el);
    });

    // At the very bottom of the page the last items can never cross the reveal line, so show any still waiting on screen
    const revealRemainingAtBottom = () => {
        if (window.innerHeight + window.scrollY < document.documentElement.scrollHeight - 4) return;
        targets
            .filter((el) => el.classList.contains('reveal') && !el.classList.contains('is-visible'))
            .filter((el) => {
                const box = el.getBoundingClientRect();
                return box.bottom > 0 && box.top < window.innerHeight;
            })
            .forEach((el) => show(el));
    };

    // Scroll-linked zoom: coloured sections and photo banners grow from a small rounded card to full width
    // as they scroll in, and shrink again as they scroll out, in both directions
    const zoomSections = document.querySelectorAll('main section.bg-mist, .photo-banner');
    zoomSections.forEach((section) => section.classList.add('scroll-zoom'));

    // Banner videos drift slower than the page (parallax)
    const parallaxLayers = document.querySelectorAll('.photo-banner-img');

    let ticking = false;
    const onScrollFrame = () => {
        const viewport = window.innerHeight;
        const smallest = window.innerWidth < 768 ? 0.9 : 0.84;

        zoomSections.forEach((section) => {
            const box = section.getBoundingClientRect();
            if (box.bottom < 0 || box.top > viewport) return;
            const entering = (viewport - box.top) / (viewport * 0.55);
            const leaving = box.bottom / (viewport * 0.55);
            const progress = Math.max(0, Math.min(1, entering, leaving));
            section.style.scale = (smallest + (1 - smallest) * progress).toFixed(4);
            section.style.borderRadius = `${((1 - progress) * 48).toFixed(1)}px`;
        });

        parallaxLayers.forEach((layer) => {
            const box = layer.parentElement.getBoundingClientRect();
            if (box.bottom < 0 || box.top > viewport) return;
            layer.style.translate = `0 ${((box.top + box.height / 2 - viewport / 2) * -0.12).toFixed(1)}px`;
        });

        revealRemainingAtBottom();
        ticking = false;
    };

    // Safety net for very fast scrolling: once scrolling pauses, show anything on screen and reset anything off it
    const syncReveals = () => {
        const viewport = window.innerHeight;
        targets.forEach((el) => {
            const box = el.getBoundingClientRect();
            const waiting = el.classList.contains('reveal') && !el.classList.contains('is-visible');
            if (box.bottom <= 0 || box.top >= viewport) {
                if (!waiting) reset(el);
            } else if (waiting && box.top < viewport * 0.94) {
                show(el);
            }
        });
        revealRemainingAtBottom();
    };
    let scrollPause = null;
    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) requestAnimationFrame(onScrollFrame);
            ticking = true;
            clearTimeout(scrollPause);
            scrollPause = setTimeout(syncReveals, 160);
        },
        { passive: true },
    );
    window.addEventListener('resize', onScrollFrame);
    onScrollFrame();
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
    input.addEventListener('blur', () => {
        close();
        // A short form left in the box ("ug", "ebbs", "kla") becomes the full name, so enquiries read the same
        const standard = standardise(input.dataset.places, input.value);
        if (standard && standard !== input.value) {
            input.value = standard;
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });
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
    // Date of birth (data-past-dates) is the one date that must be in the past
    form.querySelectorAll('input[type="date"]:not([data-past-dates])').forEach((input) => (input.min = today));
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

// After an enquiry sends: the form's pop-up closes and the thank-you pop-up opens (greeting them by first name).
// The form is cleared for next time. Without the thank-you pop-up, the message shows under the form instead.
function showThanks(form) {
    const thanks = document.getElementById('enquiry-thanks');
    const firstName = form.elements.full_name?.value.trim().split(/\s+/)[0] ?? '';
    form.reset();
    status(form, '');
    if (!thanks?.showModal) {
        status(form, thanks?.querySelector('#enquiry-thanks-text')?.textContent ?? 'Thank you! We’ve received your enquiry.');
        return;
    }
    thanks.querySelector('[data-thanks-name]').textContent = firstName ? `, ${firstName}` : '';
    form.closest('dialog')?.close();
    thanks.showModal();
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
            showThanks(form);
        } catch {
            status(form, ERROR, true);
        } finally {
            button.disabled = false;
        }
    }),
);
