{{-- Airport transfers. Expects: $prefix --}}
<x-form.enquiry type="transfer" :prefix="$prefix" submit="Send Transfer Enquiry" message-label="Flight number, luggage or other requests">
    <x-form.chips class="wide" name="transfer_type" label="Transfer type" :options="['Airport pick-up', 'Airport drop-off', 'Both ways']" checked="Airport pick-up" />
    <x-form.place :id="$prefix.'-airport'" name="airport" label="Airport" source="airports" placeholder="e.g. Entebbe (EBB)" value="Entebbe (EBB), Uganda" required />
    <div>
        <label class="field-label" for="{{ $prefix }}-address">Pick-up or drop-off address</label>
        <input id="{{ $prefix }}-address" name="address" class="field" placeholder="Hotel, home or office address" required>
    </div>
    <div>
        <label class="field-label" for="{{ $prefix }}-date">Transfer date</label>
        <input id="{{ $prefix }}-date" name="departure" type="date" class="field" required>
    </div>
    <div>
        <label class="field-label" for="{{ $prefix }}-time">Approximate time</label>
        <input id="{{ $prefix }}-time" name="transfer_time" type="time" class="field">
    </div>
    <div class="wide steppers">
        <x-form.stepper :id="$prefix.'-travellers'" name="adults" label="Travellers" :min="1" :max="50" />
        <x-form.stepper :id="$prefix.'-bags'" name="bags" label="Bags" :max="40" :value="1" />
    </div>
</x-form.enquiry>
