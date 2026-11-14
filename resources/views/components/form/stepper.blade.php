{{-- Number picker with − / + buttons so clients don't have to type quantities --}}
@props(['id', 'name', 'label', 'min' => 0, 'max' => 20, 'value' => null, 'hint' => null])
@php($value ??= $min)
<div>
    <label class="field-label" for="{{ $id }}">{{ $label }}</label>
    <div class="stepper" role="group" aria-label="{{ $label }}">
        <button type="button" class="stepper-btn" data-step="-1" aria-label="Fewer {{ strtolower($label) }}" aria-controls="{{ $id }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14"/></svg>
        </button>
        <input id="{{ $id }}" name="{{ $name }}" type="number" inputmode="numeric" class="stepper-input" min="{{ $min }}" max="{{ $max }}" value="{{ $value }}" data-default="{{ $value }}" readonly>
        <button type="button" class="stepper-btn" data-step="1" aria-label="More {{ strtolower($label) }}" aria-controls="{{ $id }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
        </button>
    </div>
    @if ($hint)
        <p class="field-hint">{{ $hint }}</p>
    @endif
</div>
