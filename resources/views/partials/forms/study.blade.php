{{-- Study abroad and scholarships. Expects: $prefix --}}
<x-form.enquiry type="study" :prefix="$prefix" submit="Send Study Enquiry" message-label="Tell us about your studies so far">
    <x-form.place :id="$prefix.'-destination'" name="destination" label="Preferred study destination" source="countries" placeholder="e.g. China, Canada, Germany" required />
    <div>
        <label class="field-label" for="{{ $prefix }}-level">Level of study</label>
        <select id="{{ $prefix }}-level" name="study_level" class="field" required>
            <option value="">Select a level</option>
            <option>Certificate / Diploma</option>
            <option>Bachelor’s degree</option>
            <option>Master’s degree</option>
            <option>PhD / Doctorate</option>
            <option>Foundation / Language course</option>
            <option>Short course</option>
        </select>
    </div>
    <div class="wide">
        <label class="field-label" for="{{ $prefix }}-course">Course or field of interest</label>
        <input id="{{ $prefix }}-course" name="course" class="field" placeholder="e.g. Nursing, Computer Science">
    </div>
    <x-form.chips class="wide" name="intake" label="Preferred intake" :options="['January', 'May', 'September', 'Not sure yet']" checked="Not sure yet" />
    <x-form.chips class="wide" name="funding" label="Funding" :options="['Scholarship', 'Self-sponsored', 'Either']" checked="Either" />
</x-form.enquiry>
