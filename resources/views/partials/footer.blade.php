@php
    $columns = ['programs' => 'Programs', 'services' => 'Services'];
@endphp
<footer class="site-footer">
    <div class="wrap grid sm:grid-cols-2 lg:grid-cols-[1.3fr_1fr_1fr_1.2fr] gap-10 pt-14 pb-10">
        <div>
            <a href="{{ route('home') }}" aria-label="Aventra home" class="inline-block">
                <img class="footer-logo" width="514" height="317" loading="lazy" alt="Official Aventra International Agency Ltd logo, with teal aircraft and teal and gold swooshes" src="{{ asset('images/logo-header.jpg') }}">
            </a>
            <p class="body-copy mt-4 mb-5 max-w-xs text-[0.95rem]">Education, international career and travel guidance from Ntinda, Kampala.</p>
            @include('partials.socials')
        </div>

        @foreach ($columns as $route => $label)
            <nav aria-label="{{ $label }}">
                <p class="footer-heading">{{ $label }}</p>
                <ul class="space-y-2.5">
                    @foreach (config("navigation.$route") as $anchor => [$title])
                        <li><a class="footer-link" href="{{ route($route) }}#{{ $anchor }}">{{ $title }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endforeach

        <div>
            <p class="footer-heading">Get in touch</p>
            <address class="not-italic space-y-3 text-[0.95rem]">
                <p class="footer-contact">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                    <span>Ntinda, Kampala, Uganda</span>
                </p>
                <a class="footer-contact footer-link" href="tel:+256786306670">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <span>+256 786 306 670</span>
                </a>
                <a class="footer-contact footer-link" href="mailto:info@aventraug.com">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                    <span>info@aventraug.com</span>
                </a>
            </address>
        </div>
    </div>

    <div class="border-t border-[#e3eae5]">
        <div class="wrap flex flex-col sm:flex-row items-center justify-between gap-3 py-5 text-[0.875rem] text-muted">
            <p>&copy; {{ date('Y') }} Aventra International Agency Ltd. All rights reserved.</p>
            <div class="flex items-center gap-5">
                <a class="footer-link" href="{{ route('about') }}">About</a>
                <a class="footer-link" href="{{ route('faqs') }}">FAQs</a>
                <a class="footer-link" href="{{ route('contact') }}">Contact</a>
                <a class="footer-link font-bold text-teal" href="#top">Back to top ↑</a>
            </div>
        </div>
    </div>
</footer>
