{{-- General enquiry (contact page, IELTS, internships, careers). Expects: $prefix --}}
@php
    $interests = [
        'Study Abroad', 'China Scholarships', 'IELTS', 'Hospitality Internships', 'Agriculture Paid Internships', 'International Career Opportunities',
        'Hospitality & Tourism', 'Healthcare & Caregiving', 'Agriculture & Farm Operations', 'Manufacturing & Industrial Services',
        'Food Production & Processing', 'Skilled Trades & Technical Services', 'Air Ticketing', 'Visa Application Assistance',
        'Hotel Bookings & Accommodation', 'Tour Packages', 'Safaris', 'Airport Transfers', 'Other enquiry',
    ];
@endphp
<x-form.enquiry type="general" :prefix="$prefix" message-label="Message" :message-required="true">
    <div>
        <label class="field-label" for="{{ $prefix }}-interest">Programme or service of interest</label>
        <select id="{{ $prefix }}-interest" name="interest" class="field" required>
            <option value="">Select an interest</option>
            @foreach ($interests as $interest)
                <option>{{ $interest }}</option>
            @endforeach
        </select>
    </div>
    <x-form.place :id="$prefix.'-destination'" name="destination" label="Destination country, if any" source="countries" placeholder="e.g. Germany" />
</x-form.enquiry>
