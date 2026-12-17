{{-- Tour packages and safaris. Expects: $prefix --}}
<x-form.enquiry type="trip" :prefix="$prefix" message-label="Accommodation preferences, questions or special requests">
    <input type="hidden" name="kind" value="">
    <x-form.place class="wide" :id="$prefix.'-destination'" name="destination" label="Destination" source="trips" placeholder="Choose a package or search any city or country" required />
    <div>
        <label class="field-label" for="{{ $prefix }}-departure">Preferred departure date</label>
        <input id="{{ $prefix }}-departure" name="departure" type="date" class="field" required>
    </div>
    <div>
        <label class="field-label" for="{{ $prefix }}-return">Preferred return date</label>
        <input id="{{ $prefix }}-return" name="return_date" type="date" class="field" required>
    </div>
    <div class="wide steppers">
        <x-form.stepper :id="$prefix.'-adults'" name="adults" label="Adults" :min="1" :max="50" :value="2" />
        <x-form.stepper :id="$prefix.'-children'" name="children" label="Children" :max="30" />
        <x-form.stepper :id="$prefix.'-rooms'" name="rooms" label="Rooms" :min="1" :max="30" />
    </div>
    <x-form.chips class="wide" name="trip_type" label="Type of trip" :options="\App\Cms\FormChoices::options('trip_type')" :checked="\App\Cms\FormChoices::start('trip_type')" />
    <x-form.chips class="wide" name="accommodation" label="Accommodation" :options="\App\Cms\FormChoices::options('accommodation')" :checked="\App\Cms\FormChoices::start('accommodation')" />
</x-form.enquiry>
