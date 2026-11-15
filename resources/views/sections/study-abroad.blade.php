@php
    $studySupport = [
        'University and course selection.',
        'University admissions.',
        'Fully funded and partial scholarship applications.',
        'Visa documentation and application guidance.',
        'IELTS coaching and test scheduling support.',
        'Travel, accommodation and pre-departure guidance.',
    ];
@endphp
<section id="study-programmes" class="section-pad overflow-hidden">
    <div class="wrap">
        <article id="study" class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div class="order-2 lg:order-1">
                <p class="eyebrow mb-3">International education</p>
                <h2 class="display mb-5 text-ink font-heading font-semibold text-[1.75rem] md:text-[2.25rem]">Study Abroad</h2>
                <p class="body-copy mb-6 text-[1.0625rem] max-w-lg">Aventra helps students consider international education options and prepare for applications. Scholarship opportunities may be fully funded or partial, depending on the institution and opportunity.</p>
                <ul class="spotlight-list mb-6">
                    @foreach ($studySupport as $item)
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>
                <p class="body-copy mb-7 text-[0.95rem]">Course requirements and scholarship terms vary. Admission, funding and visa approval are not guaranteed.</p>
                <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="study" data-interest="Study Abroad" href="{{ route('contact') }}">Enquire About Study Abroad</a>
            </div>

            <div class="spotlight-collage is-mirrored order-1 lg:order-2">
                <img class="spotlight-main" loading="eager" alt="Students studying together in a bright modern library" src="{{ asset('images/students-studying-together-in-a-bright-modern-libr.jpg') }}">
                <img class="spotlight-inset" loading="eager" alt="Students standing outside a modern university building" src="{{ asset('images/students-standing-outside-a-modern-educational-bui.jpg') }}">
                <p class="spotlight-badge">
                    <span class="spotlight-badge-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21.42 10.92a1 1 0 0 0-.02-1.84l-8.57-3.9a2 2 0 0 0-1.66 0l-8.57 3.9a1 1 0 0 0 0 1.83l8.57 3.91a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/></svg>
                    </span>
                    <span><strong>Scholarships</strong><br>Fully funded &amp; partial</span>
                </p>
            </div>
        </article>
    </div>
</section>

<section id="scholarships-ielts" class="section-pad bg-mist">
    <div class="wrap">
        <div class="max-w-3xl mb-10">
            <p class="eyebrow mb-3">Scholarships and language preparation</p>
            <h2 class="display text-ink font-heading font-semibold text-[1.75rem] md:text-[2rem]">China Scholarships &amp; IELTS</h2>
        </div>
        <div class="grid md:grid-cols-2 gap-6">
            <article id="china-scholarships" class="card feature-card flex flex-col">
                <div class="feature-card-media">
                    <img class="card-img" loading="lazy" alt="Students walking together on a university campus" src="{{ asset('images/students-walking-together-on-a-university-campus.jpg') }}">
                    <span class="feature-badge">Ongoing · No fixed deadline</span>
                </div>
                <div class="p-7 md:p-8 flex flex-col flex-1">
                    <h3 class="display mb-3 text-ink font-heading font-semibold text-[1.4rem]">China Scholarship Opportunities</h3>
                    <p class="body-copy mb-6 flex-1 text-[1rem]">Aventra currently has ongoing China scholarship opportunities. According to the information provided by Aventra, these do not have a fixed deadline. Enquire about available options, eligibility, requirements and application procedures. Awards and admission are not guaranteed.</p>
                    <a class="btn enquiry-link self-start bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="study" data-interest="China Scholarships" data-destination="China" href="{{ route('contact') }}">Enquire About China Scholarships</a>
                </div>
            </article>

            <article id="ielts" class="card feature-card flex flex-col">
                <div class="feature-card-media">
                    <img class="card-img" loading="lazy" alt="Student preparing for an examination with books and a laptop" src="{{ asset('images/student-preparing-for-an-examination-with-books-an.jpg') }}">
                    <span class="feature-badge">Flexible online classes</span>
                </div>
                <div class="p-7 md:p-8 flex flex-col flex-1">
                    <h3 class="display mb-3 text-ink font-heading font-semibold text-[1.4rem]">IELTS</h3>
                    <ul class="skill-chips mb-4" aria-label="IELTS skills covered">
                        @foreach (['Listening', 'Reading', 'Writing', 'Speaking'] as $skill)
                            <li>{{ $skill }}</li>
                        @endforeach
                    </ul>
                    <p class="body-copy mb-6 flex-1 text-[1rem]">Support may include mock tests, performance feedback, test strategies, time management and flexible online classes. IELTS preparation can help students planning to study abroad, but coaching does not guarantee a test score or university admission. Confirm test scheduling arrangements on enquiry.</p>
                    <a class="btn enquiry-link self-start bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="general" data-interest="IELTS" href="{{ route('contact') }}">Enquire About IELTS</a>
                </div>
            </article>
        </div>
    </div>
</section>
