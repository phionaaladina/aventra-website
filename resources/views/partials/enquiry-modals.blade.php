@php
    // Opened by any element with data-enquiry="<type>" (see app.js); headings and intros come from Site-wide settings
    $forms = $site->section('enquiry_forms');
    $modals = collect(['flight', 'visa', 'study', 'trip', 'hotel', 'transfer', 'general'])
        ->mapWithKeys(fn (string $type) => [$type => [$forms["{$type}_title"], $forms["{$type}_intro"]]]);
@endphp
@foreach ($modals as $type => [$title, $intro])
    <dialog id="enquiry-{{ $type }}" class="enquiry-modal" aria-labelledby="enquiry-{{ $type }}-title">
        <div class="enquiry-modal-head">
            <div>
                <p class="eyebrow mb-2 enquiry-modal-context" hidden></p>
                <h2 id="enquiry-{{ $type }}-title" class="display text-ink font-heading heading-size-[1.5rem]">{{ $title }}</h2>
                <p class="body-copy mt-2 text-body">{{ $intro }}</p>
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

{{-- Thank-you pop-up: after any enquiry form sends, its pop-up closes and this one opens in its place (app.js) --}}
<dialog id="enquiry-thanks" class="enquiry-modal enquiry-thanks" aria-labelledby="enquiry-thanks-title" aria-describedby="enquiry-thanks-text">
    <div class="enquiry-thanks-body">
        <span class="enquiry-thanks-icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
        </span>
        <h2 id="enquiry-thanks-title" class="display text-ink font-heading heading-size-[1.5rem]">Thank you<span data-thanks-name></span>!</h2>
        <p id="enquiry-thanks-text" class="body-copy text-body">We’ve received your enquiry and our team will review your request and get back to you within 1 hour.<br><br>We look forward to assisting you!</p>
        <button type="button" class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" data-close>Done</button>
    </div>
</dialog>
