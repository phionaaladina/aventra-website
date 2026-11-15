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
        <div class="grid md:grid-cols-2 gap-6">
            <article class="soft-panel p-7 md:p-9">
                <h3 class="display mb-5 text-ink font-heading font-semibold text-[1.375rem]">Study Abroad &amp; Internships</h3>
                <ul class="offer-list mb-7">
                    @foreach ($programmes as [$label, $url])
                        <li><a href="{{ $url }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
                <a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ route('study-abroad') }}">Explore Study Abroad</a>
            </article>
            <article class="soft-panel p-7 md:p-9">
                <h3 class="display mb-5 text-ink font-heading font-semibold text-[1.375rem]">Travel Services</h3>
                <ul class="offer-list mb-7">
                    @foreach ($services as [$label, $url])
                        <li><a href="{{ $url }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
                <a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ route('services') }}">View All Services</a>
            </article>
        </div>
    </div>
</section>
