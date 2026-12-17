@php
    // Edited in the admin under Site-wide settings → Footer
    $footer = $site->section('footer');
    $extraPayments = array_filter($site->items('footer', 'extra_payments'), fn (array $payment): bool => filled($payment['logo'] ?? null));
    $hasPayments = $footer['show_airtel'] || $footer['show_mtn'] || $footer['show_cards'] || $extraPayments !== [];
    $brand = $site->section('brand');
    $contact = $site->section('contact');
@endphp
<footer class="site-footer">
    <div class="wrap footer-grid">
        <div class="footer-brand">
            <a href="{{ route('home') }}" aria-label="Aventra home" class="inline-block">
                <img class="footer-logo" width="698" height="428" loading="lazy" alt="{{ $brand['logo_alt'] }}" {{ \App\Cms\WebPhoto::attributes($brand['logo'], 'logo') }}>
            </a>
            @if (filled($brand['footer_tagline']))
                <p class="body-copy mt-6 max-w-[260px] text-body leading-[1.7]">{{ $brand['footer_tagline'] }}</p>
            @endif
        </div>

        <nav aria-label="{{ $footer['links_heading'] }}">
            <p class="footer-heading">{{ $footer['links_heading'] }}</p>
            <ul class="footer-list">
                @foreach ($site->items('footer', 'links') as $link)
                    <li><a class="footer-nav-link" href="{{ \App\Cms\Links::url($link['link'] ?? null) }}">{{ $link['label'] ?? '' }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div>
            <p class="footer-heading">{{ $footer['contact_heading'] }}</p>
            <address class="footer-contacts not-italic">
                <p class="footer-contact-row">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                    <span>{{ $contact['address_short'] }}</span>
                </p>
                @foreach (array_filter([$contact['phone'], $contact['phone_2'] ?? null]) as $phoneNumber)
                <a class="footer-contact-row footer-nav-link" href="tel:{{ preg_replace('/[^\d+]/', '', $phoneNumber) }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <span>{{ $phoneNumber }}</span>
                </a>
                @endforeach
                <a class="footer-contact-row footer-nav-link" href="mailto:{{ $contact['email'] }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                    <span>{{ $contact['email'] }}</span>
                </a>
            </address>
        </div>

        {{-- Accepted payment methods: square brand tiles with a wide Visa + Mastercard tile under them (logos in public/images/payments) --}}
        @if ($hasPayments)
        <div>
            <p class="footer-heading">{{ $footer['payments_heading'] }}</p>
            <ul class="payment-tiles" aria-label="Accepted payment methods">
                @if ($footer['show_airtel'])
                <li class="payment-tile payment-tile-airtel">
                    <img src="{{ asset('images/payments/airtel.svg') }}" alt="Airtel" width="39" height="40">
                    <span class="payment-tile-name">money</span>
                </li>
                @endif
                @if ($footer['show_mtn'])
                <li class="payment-tile payment-tile-mtn">
                    <img src="{{ asset('images/payments/mtn.svg') }}" alt="MTN" width="60" height="30">
                    <span class="payment-tile-name">MoMo</span>
                </li>
                @endif
                @if ($footer['show_cards'])
                <li class="payment-tile payment-tile-cards">
                    <img src="{{ asset('images/payments/visa.svg') }}" alt="Visa" width="68" height="22">
                    <img src="{{ asset('images/payments/mastercard.svg') }}" alt="Mastercard" width="60" height="38">
                </li>
                @endif
                @foreach ($extraPayments as $payment)
                    <li class="payment-tile payment-tile-extra">
                        <img loading="lazy" alt="{{ $payment['name'] ?? '' }}" {{ \App\Cms\WebPhoto::attributes($payment['logo'], 'logo') }}>
                    </li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>

    <div class="footer-bottom">
        <div class="wrap footer-bottom-inner flex flex-col lg:flex-row items-center justify-between gap-4 py-6 text-[0.875rem]">
            <p class="text-center lg:text-left">&copy; {{ date('Y') }} {{ $brand['copyright'] }}. {{ $footer['rights_text'] }}</p>
            @include('partials.socials', ['class' => 'footer-socials justify-center'])
            <a class="footer-top-link" href="#top">
                {{ $footer['top_label'] }}
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg>
            </a>
        </div>
    </div>
</footer>
