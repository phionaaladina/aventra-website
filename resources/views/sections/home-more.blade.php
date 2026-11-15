@php
    $programmes = [
        ['Study Abroad', 'Courses, admissions and application guidance.', route('study-abroad').'#study', '<path d="M21.42 10.92a1 1 0 0 0-.02-1.84l-8.57-3.9a2 2 0 0 0-1.66 0l-8.57 3.9a1 1 0 0 0 0 1.83l8.57 3.91a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>'],
        ['China Scholarships', 'Ongoing opportunities to study in China.', route('study-abroad').'#china-scholarships', '<circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>'],
        ['IELTS Preparation', 'Listening, Reading, Writing and Speaking.', route('study-abroad').'#ielts', '<path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>'],
        ['Internships Abroad', 'Hospitality and paid agriculture internships in Europe.', route('study-abroad').'#hospitality', '<path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/><rect width="20" height="14" x="2" y="6" rx="2"/>'],
    ];
@endphp
<section id="study-abroad-programmes" class="section-pad overflow-hidden">
    <div class="wrap grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
        <div class="order-2 lg:order-1">
            <p class="eyebrow mb-3">Beyond travel</p>
            <h2 class="display mb-5 text-ink font-heading font-semibold text-[1.75rem] md:text-[2rem]">Study Abroad &amp; Internships</h2>
            <p class="body-copy mb-7 text-[1rem] max-w-lg">Admissions, scholarships, language preparation and internships abroad, with guidance from your first question to arrival.</p>
            <div class="grid sm:grid-cols-2 gap-3 mb-8">
                @foreach ($programmes as [$title, $text, $url, $icon])
                    <a class="programme-tile" href="{{ $url }}">
                        <span class="programme-tile-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icon !!}</svg>
                        </span>
                        <span>
                            <strong class="programme-tile-title">{{ $title }}</strong>
                            <span class="programme-tile-text">{{ $text }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
            <a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ route('study-abroad') }}">View all programmes</a>
        </div>

        {{-- Photo collage, mirrored from the safari spotlight: round inset bottom-left, badge on the right --}}
        <div class="spotlight-collage is-mirrored order-1 lg:order-2">
            <img class="spotlight-main" loading="eager" alt="Students walking together on a university campus" src="{{ asset('images/students-walking-together-on-a-university-campus.jpg') }}">
            <img class="spotlight-inset" loading="eager" alt="Student preparing for an examination with books and notes" src="{{ asset('images/student-preparing-for-an-examination-with-books-an.jpg') }}">
            <p class="spotlight-badge">
                <span class="spotlight-badge-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                </span>
                <span><strong>China scholarships</strong><br>Ongoing opportunities</span>
            </p>
        </div>
    </div>
</section>
