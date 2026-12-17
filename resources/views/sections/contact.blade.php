{{-- Contact: bright photo under a white wash; details (Site-wide settings) on the left, the form card on the right --}}
@php
    $section = $page->section('contact');
    $contact = $site->section('contact');
@endphp
<section id="contact" class="contact-hero section-pad">
    <img class="contact-hero-img" loading="eager" fetchpriority="high" alt="" {{ \App\Cms\WebPhoto::attributes($section['image'], 'full') }}{{ \App\Cms\Media::style($section, 'image') }}>
    <div class="wrap contact-hero-inner grid lg:grid-cols-[.85fr_1.15fr] gap-10 lg:gap-14 items-start">
        <div class="contact-hero-text">
            <p class="eyebrow mb-3">{{ $section['eyebrow'] }}</p>
            <h1 class="display mb-4 text-ink font-heading heading-size-[2rem] md:heading-size-[2.5rem]">{{ $section['title'] }}</h1>
            @if (filled($section['intro']))
                <p class="mb-8 max-w-md leading-[1.65] text-muted text-body">{{ $section['intro'] }}</p>
            @endif
            <address class="contact-details not-italic">
                <p class="contact-row">
                    <span class="contact-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg></span>
                    <span><strong>{{ $contact['company'] }}</strong><br>{!! nl2br(e($contact['address_full'])) !!}</span>
                </p>
                @foreach (array_filter([$contact['phone'], $contact['phone_2'] ?? null]) as $phoneNumber)
                <a class="contact-row" href="tel:{{ preg_replace('/[^\d+]/', '', $phoneNumber) }}">
                    <span class="contact-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>
                    <span><small>{{ $site->section('labels')['call'] }}</small>{{ $phoneNumber }}</span>
                </a>
                @endforeach
                <a class="contact-row" href="mailto:{{ $contact['email'] }}">
                    <span class="contact-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg></span>
                    <span><small>{{ $site->section('labels')['email'] }}</small>{{ $contact['email'] }}</span>
                </a>
                @if (filled($contact['website_url']))
                <a class="contact-row" href="{{ $contact['website_url'] }}" target="_blank" rel="noopener noreferrer">
                    <span class="contact-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg></span>
                    <span><small>{{ $site->section('labels')['website'] }}</small>{{ $contact['website_label'] ?: $contact['website_url'] }}</span>
                </a>
                @endif
            </address>
            @if (\App\Cms\Socials::linked($site->section('socials')))
                <p class="field-label mt-8 mb-3">{{ $site->section('labels')['follow'] }}</p>
                @include('partials.socials', ['class' => 'contact-socials'])
            @endif
            <a class="btn mt-8 bg-teal leading-[normal] text-white font-bold text-[1rem]" href="https://wa.me/{{ $contact['whatsapp'] }}" target="_blank" rel="noopener noreferrer">{{ $section['whatsapp_button'] }}</a>
        </div>

        <div class="card contact-form-card p-6 md:p-9">
            <h3 class="display mb-2 text-ink font-heading heading-size-[1.5rem]">{{ $section['form_title'] }}</h3>
            <p class="body-copy mb-6 text-body">{{ $section['form_intro'] }}</p>
            {{-- Posts to EnquiryController as a general enquiry; links from "Enquire about…" buttons pass ?interest= to label the message --}}
            <form id="contact-form" class="enquiry-form form-grid" novalidate method="post" action="{{ route('enquiries.store') }}">
                @csrf
                <input type="hidden" name="form_type" value="general">
                <input type="hidden" name="programme_interest" value="{{ request('interest', 'General message') }}">
                <div>
                    <label class="field-label" for="contact-name">Full name</label>
                    <input id="contact-name" name="full_name" autocomplete="name" class="field" required>
                </div>
                <div>
                    <label class="field-label" for="contact-phone">Phone number</label>
                    <input id="contact-phone" name="phone" type="tel" autocomplete="tel" class="field" required>
                </div>
                <div class="wide">
                    <label class="field-label" for="contact-email">Email address</label>
                    <input id="contact-email" name="email" type="email" autocomplete="email" class="field" required>
                </div>
                <div class="wide">
                    <label class="field-label" for="contact-message">Your message</label>
                    <textarea id="contact-message" name="message" rows="5" class="field" required></textarea>
                </div>
                <div class="wide">
                    <button class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" type="submit">{{ $section['form_button'] }}</button>
                    <p class="form-status mt-3 text-sm" role="status" aria-live="polite"></p>
                </div>
            </form>
        </div>
    </div>
</section>
