<section class="section-pad bg-mist">
    <div class="wrap">
        <p class="eyebrow mb-3 leading-[normal] text-teal font-normal text-[1rem]">Start here</p>
        <h2 class="display mb-4 leading-[normal] text-ink font-heading font-semibold text-[1.5rem]">Two ways to get moving.</h2>
        <p class="body-copy mb-9 max-w-2xl leading-[normal] text-muted font-normal text-[1rem]">Planning your education or your next flight? Find the right starting point, then explore the rest of what Aventra offers.</p>
        <div class="grid md:grid-cols-2 gap-6">
            <article class="card">
                <img class="card-img" loading="lazy" decoding="async" alt="Adults studying in a modern library" src="{{ asset('images/adults-studying-in-a-modern-library.jpg') }}">
                <div class="p-7">
                    <h3 class="display mb-3 leading-[normal] text-ink font-heading font-semibold text-[1.1875rem]">Study Abroad</h3>
                    <p class="body-copy mb-5 leading-[normal] text-muted font-normal text-[1rem]">Explore courses, admissions, scholarships and practical preparation for international study.</p>
                    <a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ route('study-abroad') }}#study">Explore Study Abroad</a>
                </div>
            </article>
            <article class="card">
                <img class="card-img" loading="lazy" decoding="async" alt="Passengers waiting beside aircraft at an airport terminal" src="{{ asset('images/passengers-waiting-beside-aircraft-at-an-airport-t.jpg') }}">
                <div class="p-7">
                    <h3 class="display mb-3 leading-[normal] text-ink font-heading font-semibold text-[1.1875rem]">Air Ticketing</h3>
                    <p class="body-copy mb-5 leading-[normal] text-muted font-normal text-[1rem]">Ask about flights, reservations, changes and travel arrangements.</p>
                    <a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ route('services') }}#air-ticketing">Explore Air Ticketing</a>
                </div>
            </article>
        </div>
        <div class="grid sm:grid-cols-3 gap-4 mt-6">
            <a href="{{ route('study-abroad') }}#hospitality" class="card block p-5"><span class="block leading-[normal] text-ink font-normal text-[1rem]">Hospitality Internships →</span></a>
            <a href="{{ route('study-abroad') }}#uk-scholarships" class="card block p-5"><span class="block leading-[normal] text-ink font-normal text-[1rem]">UK Partial Scholarships →</span></a>
            <a href="{{ route('tours') }}" class="card block p-5"><span class="block leading-[normal] text-ink font-normal text-[1rem]">Tour Packages &amp; Safaris →</span></a>
        </div>
    </div>
</section>
