{{-- Client testimonials (Home → Client testimonials). Only those with "Show on website" switched on appear; while none is,
     an invitation to share an experience shows instead. --}}
@php($testimonials = $page->section('testimonials'))
@php($items = collect($page->items('testimonials', 'items'))
    ->filter(fn (array $item): bool => filled($item['quote'] ?? null) && filled($item['name'] ?? null) && ($item['visible'] ?? true)))
<section id="testimonials" class="section-pad">
    <div class="wrap">
        <x-section-heading :eyebrow="$testimonials['eyebrow']" :title="$testimonials['title']" :intro="$testimonials['intro'] ?? null"/>
        @if ($items->isNotEmpty())
            <div class="testimonial-grid">
                @foreach ($items as $item)
                    <figure class="testimonial-card">
                        <svg class="testimonial-mark" xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7.2 6C4.9 7.2 3.5 9.4 3.5 12.3V18h6v-6H6.6c.1-1.9 1-3.2 2.6-4zM17.2 6c-2.3 1.2-3.7 3.4-3.7 6.3V18h6v-6h-2.9c.1-1.9 1-3.2 2.6-4z"/></svg>
                        <blockquote class="testimonial-quote">{{ $item['quote'] }}</blockquote>
                        <figcaption class="testimonial-person">
                            @if (filled($item['photo'] ?? null))
                                <img class="testimonial-photo" loading="lazy" alt="{{ $item['photo_alt'] ?? '' }}" src="{{ asset($item['photo']) }}"{{ \App\Cms\Media::style($item, 'photo') }}>
                            @else
                                <span class="testimonial-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr(trim($item['name']), 0, 1)) }}</span>
                            @endif
                            <span>
                                <span class="testimonial-name">{{ $item['name'] }}</span>
                                @if (filled($item['detail'] ?? null))
                                    <span class="testimonial-detail">{{ $item['detail'] }}</span>
                                @endif
                            </span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        @else
            <div class="testimonial-invite">
                <svg class="testimonial-mark" xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7.2 6C4.9 7.2 3.5 9.4 3.5 12.3V18h6v-6H6.6c.1-1.9 1-3.2 2.6-4zM17.2 6c-2.3 1.2-3.7 3.4-3.7 6.3V18h6v-6h-2.9c.1-1.9 1-3.2 2.6-4z"/></svg>
                <p class="testimonial-invite-text">{{ $testimonials['invite_text'] ?? '' }}</p>
                @if (filled($testimonials['invite_button'] ?? null))
                    <a class="btn bg-teal leading-[normal] text-white font-bold text-[1rem]" href="{{ route('contact', ['interest' => 'Testimonial']) }}">{{ $testimonials['invite_button'] }}</a>
                @endif
            </div>
        @endif
    </div>
</section>
