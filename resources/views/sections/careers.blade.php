@php
    $agricultureFacts = [
        ['Destinations', 'Denmark, Sweden, Romania, the Netherlands, Germany, among others'],
        ['Contract', '12 - 18 months up to three years'],
        ['Applicants', 'Aged 18 - 35, physically fit, with basic agricultural experience or a passion to learn'],
    ];
@endphp
<section id="work-programmes" class="section-pad">
    <div class="wrap">
        <div class="max-w-3xl mb-10">
            <p class="eyebrow mb-3">Work and gain experience</p>
            <h2 class="display mb-4 text-ink font-heading font-semibold text-[1.75rem] md:text-[2rem]">Internships Abroad</h2>
            <p class="body-copy text-[1.0625rem]">Explore paid internships and international career pathways. Every opportunity, its requirements and terms are confirmed individually before you apply.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <article id="hospitality" class="card feature-card flex flex-col">
                <div class="feature-card-media">
                    <img class="card-img" loading="lazy" alt="Chefs preparing food together in a hotel kitchen" src="{{ asset('images/receptionist-at-a-hotel-front-desk.jpg') }}">
                    <span class="feature-badge">Hotels, restaurants &amp; tourism</span>
                </div>
                <div class="p-7 md:p-8 flex flex-col flex-1">
                    <h3 class="display mb-3 text-ink font-heading font-semibold text-[1.4rem]">Hospitality Internships</h3>
                    <p class="body-copy mb-4 text-[1rem]">Ask about internship opportunities in hotels, restaurants and tourism workplaces abroad. Share your age, current profession or occupation and experience so Aventra can review suitable options with you.</p>
                    <p class="body-copy mb-6 flex-1 text-[0.92rem]">Destinations, contract terms and requirements must be confirmed for an actual opening. Placement and visa outcomes are not guaranteed.</p>
                    <a class="btn enquiry-link self-start bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="general" data-interest="Hospitality Internships" href="{{ route('contact') }}">Enquire About Hospitality Internships</a>
                </div>
            </article>

            <article id="agriculture" class="card feature-card flex flex-col">
                <div class="feature-card-media">
                    <img class="card-img" loading="lazy" alt="Two young farm workers smiling while holding chickens" src="{{ asset('images/farmers-tending-green-seedlings-in-a-greenhouse.jpg') }}">
                    <span class="feature-badge">Paid · Europe</span>
                </div>
                <div class="p-7 md:p-8 flex flex-col flex-1">
                    <h3 class="display mb-3 text-ink font-heading font-semibold text-[1.4rem]">Agriculture Paid Internships In Europe</h3>
                    <p class="body-copy mb-4 text-[1rem]">Paid practical internships on European farms: dairy, poultry, piggery, greenhouses and crop production, with a monthly salary and visa and travel assistance.</p>
                    <dl class="fact-list mb-4">
                        @foreach ($agricultureFacts as [$label, $fact])
                            <div>
                                <dt>{{ $label }}</dt>
                                <dd>{{ $fact }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <p class="body-copy mb-6 flex-1 text-[0.92rem]">Terms must be confirmed for an actual opening. Placement and visa outcomes are not guaranteed.</p>
                    <a class="btn enquiry-link self-start bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="general" data-interest="Agriculture Paid Internships" href="{{ route('contact') }}">Enquire About Agriculture Internships</a>
                </div>
            </article>
        </div>
    </div>
</section>

<section id="careers" class="section-pad bg-mist" aria-labelledby="career-heading">
    <div class="wrap grid lg:grid-cols-[1fr_.8fr] gap-10 lg:gap-14 items-center">
        <div>
            <p class="eyebrow mb-3">International employment</p>
            <h2 id="career-heading" class="display mb-4 text-ink font-heading font-semibold text-[1.75rem] md:text-[2rem]">Careers Abroad</h2>
            <p class="body-copy mb-4 text-[1.0625rem]">Explore international employment pathways. Ask Aventra about requirements and application steps for opportunities that may become available.</p>
            <p class="body-copy mb-7 text-[1rem]">These are areas of interest, not advertised vacancies. Employers, salaries, eligibility and permits depend on a specific confirmed opportunity. Employment and placement are not guaranteed.</p>
            <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="general" data-interest="International Career Opportunities" href="{{ route('contact') }}">Enquire About Career Opportunities</a>
        </div>
        <div class="image-frame h-72 lg:h-[380px]">
            <img loading="lazy" alt="Chef cooking in a busy professional kitchen" src="{{ asset('images/professionals-collaborating-in-a-modern-workplace.jpg') }}">
        </div>
    </div>
</section>
