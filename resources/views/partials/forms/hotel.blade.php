{{-- Hotel bookings. Expects: $prefix --}}
<x-form.enquiry type="hotel" :prefix="$prefix">
    <x-form.place class="wide" :id="$prefix.'-destination'" name="destination" label="City or destination" source="cities" placeholder="e.g. Nairobi, Dubai, London" required />
    <div>
        <label class="field-label" for="{{ $prefix }}-check-in">Check-in date</label>
        <input id="{{ $prefix }}-check-in" name="check_in" type="date" class="field" required>
    </div>
    <div>
        <label class="field-label" for="{{ $prefix }}-check-out">Check-out date</label>
        <input id="{{ $prefix }}-check-out" name="check_out" type="date" class="field" required>
    </div>
    <div class="wide steppers">
        <x-form.stepper :id="$prefix.'-adults'" name="adults" label="Adults" :min="1" :max="50" :value="2" />
        <x-form.stepper :id="$prefix.'-children'" name="children" label="Children" :max="30" />
        <x-form.stepper :id="$prefix.'-rooms'" name="rooms" label="Rooms" :min="1" :max="30" />
    </div>
    <x-form.chips class="wide" name="hotel_rating" label="Hotel standard" :options="\App\Cms\FormChoices::options('hotel_rating')" :checked="\App\Cms\FormChoices::start('hotel_rating')" />
    <x-form.chips class="wide" name="airport_transfer" label="Airport transfer" :options="['Yes, please', 'No, thanks']" checked="No, thanks" />
</x-form.enquiry>
