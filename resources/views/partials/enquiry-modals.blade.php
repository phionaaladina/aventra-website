@php
    // Opened by any element with data-enquiry="<type>" (see app.js)
    $modals = [
        'flight' => ['Air Ticket Enquiry', 'Tell us where and when you would like to fly. We will check routes and fares and get back to you.'],
        'visa' => ['Visa Enquiry', 'Share your destination and travel plans. Aventra provides advisory and documentation support; visa decisions rest with the embassy.'],
        'study' => ['Study Abroad Enquiry', 'Tell us where and what you would like to study and we will guide you through admissions and scholarships.'],
        'trip' => ['Check Availability & Get a Quote', 'Share your dates and group size. We will check options and send a quotation; this form does not book or reserve travel.'],
        'hotel' => ['Hotel Enquiry', 'Tell us where and when you need to stay. Rates and availability are confirmed individually.'],
        'transfer' => ['Airport Transfer Enquiry', 'Arrange airport pick-ups, drop-offs and airport-to-hotel transport. Vehicles and prices are confirmed on enquiry.'],
        'general' => ['Send an Enquiry', 'Tell us what you would like to explore and Aventra will help you understand the next practical step.'],
    ];
@endphp
@foreach ($modals as $type => [$title, $intro])
    <dialog id="enquiry-{{ $type }}" class="enquiry-modal" aria-labelledby="enquiry-{{ $type }}-title">
        <div class="enquiry-modal-head">
            <div>
                <p class="eyebrow mb-2 enquiry-modal-context" hidden></p>
                <h2 id="enquiry-{{ $type }}-title" class="display text-ink font-heading font-semibold text-[1.5rem]">{{ $title }}</h2>
                <p class="body-copy mt-2 text-[0.95rem]">{{ $intro }}</p>
            </div>
            <button type="button" class="enquiry-modal-close" data-close aria-label="Close {{ strtolower($title) }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <div class="enquiry-modal-body">
            @include("partials.forms.$type", ['prefix' => "modal-$type"])
        </div>
    </dialog>
@endforeach
