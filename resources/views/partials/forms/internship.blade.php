{{-- Paid Hospitality Internship application. Expects: $prefix, $programme (country, placements), $application (form headings) --}}
@php($placements = array_values(array_filter($programme['placements'] ?? [])))
<form id="{{ $prefix }}-form" class="enquiry-form application-form form-grid" novalidate method="post" action="{{ route('enquiries.store') }}">
    @csrf
    <input type="hidden" name="form_type" value="internship">
    <input type="hidden" name="interest" value="Paid Hospitality Internship – {{ $programme['country'] }}">

    <p class="wide form-required-note">All fields marked <span aria-hidden="true">*</span> are required.</p>

    <div>
        <label class="field-label" for="{{ $prefix }}-name">Full name</label>
        <input id="{{ $prefix }}-name" name="full_name" autocomplete="name" class="field" required>
    </div>
    <div>
        <label class="field-label" for="{{ $prefix }}-dob">Date of birth</label>
        <input id="{{ $prefix }}-dob" name="date_of_birth" type="date" autocomplete="bday" class="field" max="{{ now()->subDay()->toDateString() }}" data-past-dates required>
    </div>
    <x-form.place :id="$prefix.'-nationality'" name="nationality" label="Nationality" source="countries" placeholder="e.g. Uganda" required />
    <div>
        <label class="field-label" for="{{ $prefix }}-phone">Phone / WhatsApp number</label>
        <input id="{{ $prefix }}-phone" name="phone" type="tel" autocomplete="tel" class="field" required>
    </div>
    <div class="wide">
        <label class="field-label" for="{{ $prefix }}-email">Email address</label>
        <input id="{{ $prefix }}-email" name="email" type="email" autocomplete="email" class="field" required>
    </div>
    @if ($placements !== [])
        <x-form.chips class="wide" name="placement" label="Preferred internship placement" :options="$placements" />
    @else
        <div class="wide">
            <label class="field-label" for="{{ $prefix }}-placement">Preferred internship placement</label>
            <input id="{{ $prefix }}-placement" name="placement" class="field" required>
        </div>
    @endif
    <div class="wide">
        <label class="field-label" for="{{ $prefix }}-institution">Name of school or institution</label>
        <input id="{{ $prefix }}-institution" name="institution" autocomplete="organization" class="field" required>
    </div>
    <div class="wide">
        <label class="field-label" for="{{ $prefix }}-education">Level of education</label>
        <select id="{{ $prefix }}-education" name="education_level" class="field" required>
            <option value="">Select your level of education</option>
            <option>Secondary school (O-Level)</option>
            <option>Secondary school (A-Level)</option>
            <option>Certificate</option>
            <option>Diploma</option>
            <option>Bachelor’s degree</option>
            <option>Master’s degree</option>
            <option>Other</option>
        </select>
    </div>
    <div class="wide">
        <button class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" type="submit">{{ $application['application_button'] }}</button>
        <p class="body-copy mt-3 text-[0.9rem]">Your application goes directly to Aventra for review. Do not send passport scans or other identity documents in this form.</p>
        <p class="form-status mt-3 text-sm" role="status" aria-live="polite"></p>
    </div>
</form>
