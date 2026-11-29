{{-- Visa processing. Expects: $prefix --}}
<x-form.enquiry type="visa" :prefix="$prefix" submit="Send Visa Enquiry">
    <x-form.place :id="$prefix.'-destination'" name="destination" label="Destination country" source="countries" placeholder="e.g. Canada, United Kingdom" required />
    <x-form.place :id="$prefix.'-nationality'" name="nationality" label="Your nationality" source="countries" value="Uganda" />
    <x-form.chips class="wide" name="visa_type" label="Visa type" :options="['Tourist / Visit', 'Business', 'Student', 'Work', 'Transit', 'Family / Spouse']" checked="Tourist / Visit" />
    <div>
        <label class="field-label" for="{{ $prefix }}-travel-date">Intended travel date</label>
        <input id="{{ $prefix }}-travel-date" name="travel_date" type="date" class="field">
    </div>
    <x-form.stepper :id="$prefix.'-applicants'" name="applicants" label="Number of applicants" :min="1" :max="20" />
</x-form.enquiry>
