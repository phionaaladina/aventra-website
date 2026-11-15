<footer class="site-footer">
    <div class="wrap grid md:grid-cols-2 gap-10 py-12">
        <div>
            <a href="{{ route('home') }}" aria-label="Aventra home" class="inline-block">
                <img class="footer-logo" width="514" height="317" loading="lazy" alt="Official Aventra International Agency Ltd logo, with teal aircraft and teal and gold swooshes" src="{{ asset('images/logo-header.jpg') }}">
            </a>
            <p class="body-copy mt-4 mb-5 max-w-xs text-[0.95rem]">Connecting Flights, Destinations and Experiences.</p>
            @include('partials.socials')
        </div>

        <address class="footer-contacts not-italic">
            <p class="text-ink">Aventra International Agency Ltd</p>
            <p>Ntinda, Kampala, Uganda</p>
            <a class="footer-link" href="tel:+256786306670">+256 786 306 670</a>
            <a class="footer-link" href="mailto:info@aventraug.com">info@aventraug.com</a>
            <a class="footer-link" href="https://www.aventraug.com" target="_blank" rel="noopener noreferrer">www.aventraug.com</a>
        </address>
    </div>

    <div class="footer-bottom">
        <div class="wrap flex flex-col sm:flex-row items-center justify-between gap-3 py-5 text-[0.875rem]">
            <p>&copy; {{ date('Y') }} Aventra International Agency Ltd. All rights reserved.</p>
            <div class="flex items-center gap-5">
                <a class="footer-link" href="{{ route('faqs') }}">FAQs</a>
                <a class="footer-link" href="{{ route('contact') }}">Contact</a>
                <a class="footer-link font-bold text-gold" href="#top">Back to top ↑</a>
            </div>
        </div>
    </div>
</footer>
