@php
    $careerAreas = [
        ['Hospitality & Tourism', 'bright-modern-hotel-room-with-neutral-decor.jpg', 'Bright modern hotel room with neutral decor', 'Enquire about potential roles in hospitality and tourism workplaces. Specific opportunities and requirements need confirmation.'],
        ['Healthcare & Caregiving', 'caregiver-supporting-an-older-adult-indoors.jpg', 'Caregiver supporting an older adult indoors', 'Discuss potential healthcare and caregiving pathways and the qualifications relevant to a specific opportunity.'],
        ['Agriculture & Farm Operations', 'greenhouse-filled-with-crops-ready-for-farm-operat.jpg', 'Greenhouse filled with crops ready for farm operations', 'Explore possible agricultural employment areas. This career area is separate from the paid internship programme.'],
        ['Manufacturing & Industrial Services', 'workers-operating-equipment-in-an-industrial-facto.jpg', 'Workers operating equipment in an industrial factory', 'Ask about potential pathways in manufacturing and industrial workplaces; openings require individual confirmation.'],
        ['Food Production & Processing', 'food-production-workers-processing-dairy-products.jpg', 'Food production workers processing dairy products', 'Explore possible pathways in food production and processing, subject to confirmed opportunities and requirements.'],
        ['Skilled Trades & Technical Services', 'technician-working-carefully-on-wiring-in-a-worksh.jpg', 'Technician working carefully on wiring in a workshop', 'Ask about potential technical and trade roles. Qualifications and requirements depend on the specific opportunity.'],
    ];
@endphp
<section id="work-programmes" class="section-pad">
    <div class="wrap">
        <p class="eyebrow mb-3">Work and gain experience</p>
        <h2 class="display mb-3 text-ink font-heading font-semibold text-[1.75rem]">Internships &amp; Careers Abroad</h2>
        <p class="body-copy mb-9 max-w-2xl text-[1rem]">Explore paid internships and international career pathways. Every opportunity, its requirements and terms are confirmed individually before you apply.</p>
        <article id="hospitality" class="card mb-8">
            <div class="grid lg:grid-cols-2">
                <div class="p-7 lg:p-10">
                    <h3 class="display mb-4 leading-[normal] text-black font-heading font-semibold text-[1.5rem]">Hospitality Internships</h3>
                    <p class="body-copy mb-4 leading-[normal] text-muted font-normal text-[1rem]">Ask about internship opportunities in hotels, restaurants and tourism workplaces abroad. Share your age, current profession or occupation and experience so Aventra can review suitable options with you.</p>
                    <p class="body-copy mb-5 leading-[normal] text-muted font-normal text-[1rem]">Destinations, contract terms and requirements must be confirmed for an actual opening. Placement and visa outcomes are not guaranteed.</p>
                    <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="general" data-interest="Hospitality Internships" href="{{ route('contact') }}">Enquire About Hospitality Internships</a>
                </div>
                <img class="w-full h-[300px] lg:h-full object-cover" loading="lazy" alt="Receptionist at a hotel front desk" src="{{ asset('images/receptionist-at-a-hotel-front-desk.jpg') }}">
            </div>
        </article>
        <article id="agriculture" class="card mb-16">
            <div class="grid lg:grid-cols-2">
                <img class="w-full h-[320px] lg:h-full object-cover" loading="lazy" alt="Farmers tending green seedlings in a greenhouse" src="{{ asset('images/farmers-tending-green-seedlings-in-a-greenhouse.jpg') }}">
                <div class="p-7 lg:p-10">
                    <h3 class="display mb-4 leading-[normal] text-black font-heading font-semibold text-[1.5rem]">Agriculture Paid Internships In Europe</h3>
                    <p class="body-copy mb-4 leading-[normal] text-muted font-normal text-[1rem]">Explore paid practical internships on European farms involving dairy farming, poultry farming, piggery operations, greenhouses, crop production and other farm activities. Programme information includes a monthly salary, practical farming experience, and visa and travel assistance. Confirm the terms of any specific opportunity before applying.</p>
                    <div class="grid sm:grid-cols-2 gap-3 mb-5">
                        <div class="soft-panel p-4">
                            <h3 class="mb-2 leading-[normal] text-black font-bold text-[1rem]">Destinations</h3>
                            <p class="body-copy leading-[normal] text-muted font-normal text-[1rem]">Denmark, Sweden, Romania, the Netherlands, Germany, among others.</p>
                        </div>
                        <div class="soft-panel p-4">
                            <h3 class="mb-2 leading-[normal] text-black font-bold text-[1rem]">Stated contract length</h3>
                            <p class="body-copy leading-[normal] text-muted font-normal text-[1rem]">12 - 18 months up to three years, depending on the contract.</p>
                        </div>
                    </div>
                    <h3 class="mb-2 leading-[normal] text-black font-bold text-[1.1875rem]">Programme information on applicants</h3>
                    <p class="body-copy mb-3 leading-[normal] text-muted font-normal text-[1rem]">Aged 18 - 35, physically fit, with basic agricultural experience or a passion to learn, and willing to work abroad legally under a contract.</p>
                    <p class="body-copy mb-5 leading-[normal] text-muted font-normal text-[1rem]">Availability, salary, contract conditions and destination specific requirements must be confirmed for an actual opening. Placement and visa outcomes are not guaranteed.</p>
                    <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="general" data-interest="Agriculture Paid Internships" href="{{ route('contact') }}">Enquire About Agriculture Internships</a>
                </div>
            </div>
            <div class="grid sm:grid-cols-3 gap-3 p-5">
                <img class="w-full h-36 object-cover rounded-xl" loading="lazy" alt="Dairy farmer operating milking equipment in a barn" src="{{ asset('images/dairy-farmer-operating-milking-equipment-in-a-barn.jpg') }}">
                <img class="w-full h-36 object-cover rounded-xl" loading="lazy" alt="Chickens feeding inside a farm coop" src="{{ asset('images/chickens-feeding-inside-a-farm-coop.jpg') }}">
                <img class="w-full h-36 object-cover rounded-xl" loading="lazy" alt="Rows of tomato plants inside a greenhouse" src="{{ asset('images/rows-of-tomato-plants-inside-a-greenhouse.jpg') }}">
            </div>
        </article>
        <section id="careers" aria-labelledby="career-heading">
            <div class="grid lg:grid-cols-[1fr_.75fr] gap-8 items-center mb-8">
                <div>
                    <h3 id="career-heading" class="display mb-4 leading-[normal] text-black font-heading font-semibold text-[1.5rem]">Careers Abroad</h3>
                    <p class="body-copy mb-4 leading-[normal] text-muted font-normal text-[1.0625rem]">Explore international employment pathways across six career areas. Ask Aventra about requirements and application steps for opportunities that may become available.</p>
                    <p class="body-copy mb-5 leading-[normal] text-muted font-normal text-[1.0625rem]">These are areas of interest, not advertised vacancies. Employers, salaries, eligibility and permits depend on a specific confirmed opportunity. Employment and placement are not guaranteed.</p>
                    <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="general" data-interest="International Career Opportunities" href="{{ route('contact') }}">Enquire About Career Opportunities</a>
                </div>
                <div class="image-frame h-72">
                    <img loading="lazy" alt="Professionals collaborating in a modern workplace" src="{{ asset('images/professionals-collaborating-in-a-modern-workplace.jpg') }}">
                </div>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($careerAreas as [$title, $image, $alt, $text])
                    <article class="card flex flex-col">
                        <img class="card-img" loading="lazy" alt="{{ $alt }}" src="{{ asset('images/'.$image) }}">
                        <div class="p-6 flex flex-col flex-1">
                            <h3 class="display mb-3 leading-[normal] text-black font-heading font-semibold text-[1.4375rem]">{{ $title }}</h3>
                            <p class="body-copy mb-5 flex-1 leading-[normal] text-muted font-normal text-[1.0625rem]">{{ $text }}</p>
                            <a class="text-cta enquiry-link" data-enquiry="general" data-interest="{{ $title }}" href="{{ route('contact') }}">
                                Make an Enquiry
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
</section>
