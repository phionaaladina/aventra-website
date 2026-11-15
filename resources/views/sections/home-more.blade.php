@php
    $additional = [
        ['Study Abroad', 'students-walking-together-on-a-university-campus.jpg', 'Students walking together on a university campus', 'Ask about courses, admissions and scholarship possibilities.', 'Explore Study Abroad', route('study-abroad').'#study'],
        ['IELTS Programmes', 'student-preparing-for-an-examination-with-books-an.jpg', 'Student preparing for an examination with books and notes', 'Preparation for Listening, Reading, Writing and Speaking.', 'Explore IELTS', route('study-abroad').'#ielts'],
        ['Careers Abroad', 'professionals-collaborating-in-a-modern-workplace.jpg', 'Professionals collaborating in a modern workplace', 'Discuss possible international career pathways and paid internships.', 'Explore Careers', route('study-abroad').'#careers'],
    ];
@endphp
<section id="additional-services" class="section-pad">
    <div class="wrap">
        <x-section-heading eyebrow="Beyond travel" title="Additional Services" intro="Explore education, language preparation and international career guidance." :link="route('study-abroad')" link-label="View study abroad" />
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($additional as [$title, $image, $alt, $text, $label, $url])
                <x-highlight-card :image="$image" :alt="$alt" :title="$title" :text="$text">
                    <a class="btn bg-teal leading-[normal] text-white font-normal text-[0.95rem]" href="{{ $url }}">{{ $label }}</a>
                </x-highlight-card>
            @endforeach
        </div>
    </div>
</section>
