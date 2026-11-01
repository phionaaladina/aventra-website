<section class="section-pad">
    <div class="wrap">
        <div class="grid lg:grid-cols-2 gap-10 items-center mb-16 lg:mb-20">
            <div class="image-frame h-[300px] lg:h-[420px]">
                <img loading="lazy" alt="Professionals collaborating in a modern workplace" src="{{ asset('images/professionals-collaborating-in-a-modern-workplace.jpg') }}">
            </div>
            <div>
                <p class="eyebrow mb-3 leading-[normal] text-teal font-normal text-[1rem]">About Aventra</p>
                <h2 class="display mb-5 leading-[normal] text-ink font-heading font-semibold text-[1.6875rem]">Opportunity begins with good guidance.</h2>
                <p class="body-copy mb-6 leading-[normal] text-muted font-normal text-[1rem]">We are a Kampala-based education, travel and career consultancy. From your first consultation through applications, bookings and placement, we offer honest, personalised support for students, professionals and travellers.</p>
                <a class="btn border border-[#a9c4bf] bg-cream leading-[normal] text-ink font-normal text-[1rem]" href="{{ route('about') }}">More About Us →</a>
            </div>
        </div>

        <p class="eyebrow mb-3 leading-[normal] text-teal font-normal text-[1rem]">What we offer</p>
        <h2 class="display mb-9 leading-[normal] text-ink font-heading font-semibold text-[1.6875rem]">Programs and services in one place.</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <article class="soft-panel p-7 md:p-9">
                <h3 class="display mb-5 leading-[normal] text-ink font-heading font-semibold text-[1.375rem]">Our Programs</h3>
                <ul class="offer-list mb-7">
                    <li><a href="{{ route('programs') }}#study-abroad">Study Abroad</a></li>
                    <li><a href="{{ route('programs') }}#china-scholarships">China Scholarship Opportunities</a></li>
                    <li><a href="{{ route('programs') }}#agriculture">Agriculture Paid Internships in Europe</a></li>
                    <li><a href="{{ route('programs') }}#ielts">IELTS Preparation</a></li>
                    <li><a href="{{ route('programs') }}#careers">International Career Opportunities</a></li>
                </ul>
                <a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ route('programs') }}">View All Programs</a>
            </article>
            <article class="soft-panel p-7 md:p-9">
                <h3 class="display mb-5 leading-[normal] text-ink font-heading font-semibold text-[1.375rem]">Our Services</h3>
                <ul class="offer-list mb-7">
                    <li><a href="{{ route('services') }}#air-ticketing">Air Ticketing</a></li>
                    <li><a href="{{ route('services') }}#visas">Visa Application Assistance</a></li>
                    <li><a href="{{ route('services') }}#hotels">Hotel Bookings &amp; Accommodation</a></li>
                    <li><a href="{{ route('services') }}#packages">Safaris &amp; Tour Packages</a></li>
                    <li><a href="{{ route('services') }}#insurance">Travel Insurance</a></li>
                </ul>
                <a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ route('services') }}">View All Services</a>
            </article>
        </div>
    </div>
</section>
