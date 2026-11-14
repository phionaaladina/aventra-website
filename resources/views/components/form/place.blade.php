{{--
    Worldwide destination search. Suggestions appear as the client types (see places.js).
    source: airports (cities and airports), countries, cities, or trips (featured trips + anywhere)
--}}
@props(['id', 'name', 'label', 'source', 'placeholder' => 'Start typing…', 'required' => false, 'value' => null])
<div {{ $attributes->merge(['class' => 'place-field']) }}>
    <label class="field-label" for="{{ $id }}">{{ $label }}</label>
    <div class="place-box">
        <svg class="place-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        <input id="{{ $id }}" name="{{ $name }}" class="field place-input" type="text" value="{{ $value }}"
               data-places="{{ $source }}" placeholder="{{ $placeholder }}" autocomplete="off"
               role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="{{ $id }}-list"
               @if ($required) required @endif>
        <ul id="{{ $id }}-list" class="place-list" role="listbox" aria-label="{{ $label }} suggestions" hidden></ul>
    </div>
</div>
