@php
    $programmes = [
        ['Study Abroad', route('study-abroad').'#study'],
        ['China Scholarship Opportunities', route('study-abroad').'#china-scholarships'],
        ['IELTS Preparation', route('study-abroad').'#ielts'],
        ['Hospitality Internships', route('study-abroad').'#hospitality'],
        ['Agriculture Paid Internships in Europe', route('study-abroad').'#agriculture'],
        ['Careers Abroad', route('study-abroad').'#careers'],
    ];

    $services = [
        ['Air Ticketing', route('services').'#air-ticketing'],
        ['Visa Application Assistance', route('services').'#visas'],
        ['Hotel Bookings & Accommodation', route('services').'#hotels'],
        ['Airport Transfers', route('services').'#airport-transfers'],
        ['Tour Packages', route('tours')],
        ['Safaris', route('safaris')],
    ];
@endphp
<section id="what-we-offer" class="section-pad bg-white">
    <div class="wrap">
        <p class="eyebrow mb-3">What we offer</p>
        <h2 class="display mb-9 text-ink font-heading font-semibold text-[1.75rem]">Programmes and services in one place.</h2>
        <div class="grid lg:grid-cols-2 gap-6">
            <article class="offer-panel offer-panel-dark">
                <div class="offer-panel-head">
                    <span class="offer-panel-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21.42 10.92a1 1 0 0 0-.02-1.84l-8.57-3.9a2 2 0 0 0-1.66 0l-8.57 3.9a1 1 0 0 0 0 1.83l8.57 3.91a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/></svg>
                    </span>
                    <h3 class="display font-heading font-semibold text-[1.375rem]">Study Abroad &amp; Internships</h3>
                </div>
                <ul class="offer-links">
                    @foreach ($programmes as [$label, $url])
                        <li><a href="{{ $url }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
                <a class="btn bg-gold leading-[normal] text-ink font-normal text-[1rem]" href="{{ route('study-abroad') }}">Explore Study Abroad</a>
            </article>
            <article class="offer-panel offer-panel-sand">
                <div class="offer-panel-head">
                    <span class="offer-panel-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>
                    </span>
                    <h3 class="display font-heading font-semibold text-[1.375rem]">Travel Services</h3>
                </div>
                <ul class="offer-links">
                    @foreach ($services as [$label, $url])
                        <li><a href="{{ $url }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
                <a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ route('services') }}">View All Services</a>
            </article>
        </div>
    </div>
</section>
