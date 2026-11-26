{{--
    Shared enquiry form shell: hidden type, programme-specific fields (slot), contact details and submit.
    type: flight | visa | study | trip | hotel | transfer | general (see EnquiryController)
--}}
@props(['type', 'prefix', 'submit' => 'Send Enquiry', 'messageLabel' => 'Questions or special requests', 'messageRequired' => false, 'interest' => ''])
<form id="{{ $prefix }}-form" class="enquiry-form form-grid" novalidate method="post" action="{{ route('enquiries.store') }}">
    @csrf
    <input type="hidden" name="form_type" value="{{ $type }}">
    @if ($type !== 'general')
        <input type="hidden" name="interest" value="{{ $interest }}">
    @endif

    <p class="wide form-required-note">Fields marked <span aria-hidden="true">*</span> are required. For phone and email, one of the two is enough.</p>

    {{ $slot }}

    <div>
        <label class="field-label" for="{{ $prefix }}-name">Full name</label>
        <input id="{{ $prefix }}-name" name="full_name" autocomplete="name" class="field" required>
    </div>
    <div>
        <label class="field-label is-either" for="{{ $prefix }}-phone">Phone / WhatsApp number</label>
        <input id="{{ $prefix }}-phone" name="phone" type="tel" autocomplete="tel" class="field">
    </div>
    <div class="wide">
        <label class="field-label is-either" for="{{ $prefix }}-email">Email address</label>
        <input id="{{ $prefix }}-email" name="email" type="email" autocomplete="email" class="field">
    </div>
    <div class="wide">
        <label class="field-label" for="{{ $prefix }}-message">{{ $messageLabel }}</label>
        <textarea id="{{ $prefix }}-message" name="message" rows="3" class="field" @if ($messageRequired) required @endif></textarea>
    </div>
    <div class="wide">
        <button class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" type="submit">{{ $submit }}</button>
        <p class="body-copy mt-3 text-[0.9rem]">Give a phone number or an email address (at least one) so Aventra can reply. Do not send sensitive identity documents in this form.</p>
        <p class="form-status mt-3 text-sm" role="status" aria-live="polite"></p>
    </div>
</form>
