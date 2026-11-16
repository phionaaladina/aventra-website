@php
    $agricultureFacts = ['Denmark, Sweden, Germany & more', '12 months – 3 years', 'Ages 18 – 35'];
@endphp
<section id="work-programmes" class="section-pad">
    <div class="wrap">
        <div class="max-w-3xl mb-8">
            <p class="eyebrow mb-3">Work and gain experience</p>
            <h2 class="display mb-4 text-ink font-heading font-semibold text-[1.75rem] md:text-[2rem]">Internships Abroad</h2>
            <p class="body-copy text-[1.0625rem]">Explore paid internships and international career pathways. Every opportunity, its requirements and terms are confirmed individually before you apply.</p>
        </div>

        {{-- Each internship is a wide photo with a white panel overlapping its edge; the second row is mirrored --}}
        <div class="intern-rows">
            <article id="hospitality" class="intern-row">
                <div class="intern-media" data-img-swap>
                    <img loading="lazy" alt="Two chefs in white uniforms working together in a professional kitchen" src="{{ asset('images/chef1-web.jpg') }}">
                    <img class="img-swap-alt" loading="lazy" alt="Two wildlife wardens in uniform reading trail guides on a forest path" src="{{ asset('images/warden-web.jpg') }}">
                    <span class="feature-badge">Hotels, restaurants &amp; tourism</span>
                </div>
                <div class="intern-panel">
                    <span class="intern-number" aria-hidden="true">01</span>
                    <h3 class="display mb-2 text-ink font-heading font-semibold text-[1.35rem]">Hospitality Internships</h3>
                    <p class="body-copy mb-5 text-[0.95rem]">Hotels, restaurants, tourism and wildlife workplaces abroad. Share your age and experience and we will review options with you.</p>
                    <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[0.95rem]" data-enquiry="general" data-interest="Hospitality Internships" href="{{ route('contact') }}">Enquire About Hospitality</a>
                </div>
            </article>

            <article id="agriculture" class="intern-row is-flipped">
                <div class="intern-media">
                    <img loading="lazy" alt="Farm workers in overalls tending rows of lettuce inside a large greenhouse" src="{{ asset('images/farm-web.jpg') }}">
                    <span class="feature-badge">Paid · Europe</span>
                </div>
                <div class="intern-panel">
                    <span class="intern-number" aria-hidden="true">02</span>
                    <h3 class="display mb-2 text-ink font-heading font-semibold text-[1.35rem]">Agriculture Internships In Europe</h3>
                    <p class="body-copy mb-3 text-[0.95rem]">Paid farm work in dairy, poultry, greenhouses and crops, with visa and travel support.</p>
                    <ul class="internship-facts mb-5">
                        @foreach ($agricultureFacts as $fact)
                            <li>{{ $fact }}</li>
                        @endforeach
                    </ul>
                    <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[0.95rem]" data-enquiry="general" data-interest="Agriculture Paid Internships" href="{{ route('contact') }}">Enquire About Agriculture</a>
                </div>
            </article>
        </div>
        <p class="body-copy mt-8 text-[0.88rem]">Destinations, contract terms and requirements are confirmed for each actual opening. Placement and visa outcomes are not guaranteed.</p>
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
            <img loading="lazy" alt="Two smiling young professionals reviewing work on a tablet outside an office" src="{{ asset('images/careers-web.jpg') }}">
        </div>
    </div>
</section>
