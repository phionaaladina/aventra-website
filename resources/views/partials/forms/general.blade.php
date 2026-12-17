{{-- General enquiry (contact page, IELTS, internships). Expects: $prefix --}}
<x-form.enquiry type="general" :prefix="$prefix" message-label="Message" :message-required="true">
    <div>
        <label class="field-label" for="{{ $prefix }}-interest">Programme or service of interest</label>
        <select id="{{ $prefix }}-interest" name="interest" class="field" required>
            <option value="">Select an interest</option>
            @foreach (\App\Cms\FormChoices::options('interests') as $interest)
                <option>{{ $interest }}</option>
            @endforeach
        </select>
    </div>
    <x-form.place :id="$prefix.'-destination'" name="destination" label="Destination country, if any" source="countries" placeholder="e.g. Germany" />
</x-form.enquiry>
