@php
    $footerServices = [
        ['Air Ticketing', route('services').'#air-ticketing'],
        ['Visa Assistance', route('services').'#visas'],
        ['Hotel Bookings', route('services').'#hotels'],
        ['Airport Transfers', route('services').'#airport-transfers'],
        ['Safaris', route('safaris')],
        ['Tour Packages', route('tours')],
    ];
    $footerCompany = [
        ['About Aventra', route('about')],
        ['Study Abroad', route('study-abroad')],
        ['Internships Abroad', route('study-abroad').'#work-programmes'],
        ['FAQs', route('faqs')],
        ['Contact Us', route('contact')],
    ];
@endphp
<footer class="site-footer">
    <div class="wrap footer-grid py-14">
        <div class="footer-brand">
            <a href="{{ route('home') }}" aria-label="Aventra home" class="inline-block">
                <img class="footer-logo" width="514" height="317" loading="lazy" alt="Official Aventra International Agency Ltd logo, with teal aircraft and teal and gold swooshes" src="{{ asset('images/logo-header.jpg') }}">
            </a>
            <p class="body-copy mt-5 mb-6 max-w-xs text-[0.95rem]">Connecting Flights, Destinations and Experiences. Travel, safaris and study abroad, planned from Kampala.</p>
            @include('partials.socials')
        </div>

        <nav aria-label="Services">
            <p class="footer-heading">Services</p>
            <ul class="footer-list">
                @foreach ($footerServices as [$label, $url])
                    <li><a class="footer-nav-link" href="{{ $url }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>

        <nav aria-label="Company">
            <p class="footer-heading">Explore</p>
            <ul class="footer-list">
                @foreach ($footerCompany as [$label, $url])
                    <li><a class="footer-nav-link" href="{{ $url }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div>
            <p class="footer-heading">Get in touch</p>
            <address class="footer-contacts not-italic">
                <p class="footer-contact-row">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                    <span><span class="text-white font-bold">Aventra International Agency Ltd</span><br>Ntinda, Kampala, Uganda</span>
                </p>
                <a class="footer-contact-row footer-nav-link" href="tel:+256786306670">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <span>+256 786 306 670</span>
                </a>
                <a class="footer-contact-row footer-nav-link" href="mailto:info@aventraug.com">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                    <span>info@aventraug.com</span>
                </a>
            </address>
            <a class="btn footer-whatsapp mt-6 leading-[normal] text-[0.95rem]" href="https://wa.me/256786306670" target="_blank" rel="noopener noreferrer">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                Chat on WhatsApp
            </a>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="wrap flex flex-col sm:flex-row items-center justify-between gap-3 py-5 text-[0.875rem]">
            <p>&copy; {{ date('Y') }} Aventra International Agency Ltd. All rights reserved.</p>
            <a class="footer-top-link" href="#top">
                Back to top
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg>
            </a>
        </div>
    </div>
</footer>
