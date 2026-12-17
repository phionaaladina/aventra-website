{{-- Study abroad and scholarships. Expects: $prefix --}}
<x-form.enquiry type="study" :prefix="$prefix" message-label="Tell us about your studies so far">
    <x-form.place :id="$prefix.'-destination'" name="destination" label="Preferred study destination" source="countries" placeholder="e.g. China, Canada, Germany" required />
    <div>
        <label class="field-label" for="{{ $prefix }}-level">Level of study</label>
        <select id="{{ $prefix }}-level" name="study_level" class="field" required>
            <option value="">Select a level</option>
            @foreach (\App\Cms\FormChoices::options('study_level') as $choice)
                <option>{{ $choice }}</option>
            @endforeach
        </select>
    </div>
    <div class="wide">
        <label class="field-label" for="{{ $prefix }}-course">Course or field of interest</label>
        <input id="{{ $prefix }}-course" name="course" class="field" placeholder="e.g. Nursing, Computer Science">
    </div>
    <x-form.chips class="wide" name="intake" label="Preferred intake" :options="\App\Cms\FormChoices::options('intake')" :checked="\App\Cms\FormChoices::start('intake')" />
    <x-form.chips class="wide" name="funding" label="Funding" :options="\App\Cms\FormChoices::options('funding')" :checked="\App\Cms\FormChoices::start('funding')" />
</x-form.enquiry>
