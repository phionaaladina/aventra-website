{{-- Predefined choices shown as selectable pills (radio buttons underneath) --}}
@props(['name', 'label', 'options', 'checked' => null])
<fieldset {{ $attributes->merge(['class' => 'chip-group']) }}>
    <legend class="field-label">{{ $label }}</legend>
    <div class="chip-list">
        @foreach ($options as $option)
            <label class="chip">
                <input type="radio" name="{{ $name }}" value="{{ $option }}" @checked($option === $checked) required>
                <span>{{ $option }}</span>
            </label>
        @endforeach
    </div>
</fieldset>
