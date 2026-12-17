{{-- Seasonal Opportunities enquiry. Expects: $prefix, $programme (country), $application (form headings) --}}
<form id="{{ $prefix }}-form" class="enquiry-form application-form form-grid" novalidate method="post" action="{{ route('enquiries.store') }}">
    @csrf
    <input type="hidden" name="form_type" value="seasonal">
    <input type="hidden" name="interest" value="{{ $programme['country'] }}">

    <p class="wide form-required-note">All fields marked <span aria-hidden="true">*</span> are required.</p>

    <div>
        <label class="field-label" for="{{ $prefix }}-name">Full name</label>
        <input id="{{ $prefix }}-name" name="full_name" autocomplete="name" class="field" required>
    </div>
    <x-form.place :id="$prefix.'-nationality'" name="nationality" label="Nationality" source="countries" placeholder="e.g. Uganda" required />
    <div>
        <label class="field-label" for="{{ $prefix }}-phone">Phone / WhatsApp number</label>
        <input id="{{ $prefix }}-phone" name="phone" type="tel" autocomplete="tel" class="field" required>
    </div>
    <div>
        <label class="field-label" for="{{ $prefix }}-email">Email address</label>
        <input id="{{ $prefix }}-email" name="email" type="email" autocomplete="email" class="field" required>
    </div>
    <x-form.chips class="wide" name="area_of_interest" label="Area of interest" :options="\App\Cms\FormChoices::options('area_of_interest')" />
    <div class="wide">
        <label class="field-label" for="{{ $prefix }}-message">Tell us what opportunity you are looking for</label>
        <textarea id="{{ $prefix }}-message" name="message" rows="4" class="field" required></textarea>
    </div>
    <div class="wide">
        <button class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" type="submit">{{ $application['seasonal_button'] }}</button>
        <p class="body-copy mt-3 text-[0.9rem]">{{ $site->section('form_messages')['seasonal_note'] }}</p>
        <p class="form-status mt-3 text-sm" role="status" aria-live="polite"></p>
    </div>
</form>
