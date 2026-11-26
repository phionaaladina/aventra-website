{{-- Air ticketing pop-up (opened by the flight bar at the top of the home and Services pages, sections/flight-quote). Expects: $prefix --}}
<x-form.enquiry type="flight" :prefix="$prefix" submit="Send Flight Enquiry" interest="Air Ticketing">
    <x-form.chips class="wide" name="trip_type" label="Trip type" :options="['Return', 'One way', 'Multi-city']" checked="Return" />
    <x-form.place :id="$prefix.'-origin'" name="origin" label="Flying from" source="airports" placeholder="City or airport, e.g. Entebbe" value="Entebbe (EBB), Uganda" required />
    <x-form.place :id="$prefix.'-destination'" name="destination" label="Flying to" source="airports" placeholder="City or airport, e.g. London" required />
    <div>
        <label class="field-label" for="{{ $prefix }}-departure">Departure date</label>
        <input id="{{ $prefix }}-departure" name="departure" type="date" class="field" required>
    </div>
    <div data-hide-when="trip_type=One way">
        <label class="field-label" for="{{ $prefix }}-return">Return date</label>
        <input id="{{ $prefix }}-return" name="return_date" type="date" class="field" required>
    </div>
    <div class="wide steppers">
        <x-form.stepper :id="$prefix.'-adults'" name="adults" label="Adults" hint="12+ years" :min="1" :max="9" />
        <x-form.stepper :id="$prefix.'-children'" name="children" label="Children" hint="2–11 years" :max="8" />
        <x-form.stepper :id="$prefix.'-infants'" name="infants" label="Infants" hint="Under 2" :max="4" />
    </div>
    <x-form.chips class="wide" name="travel_class" label="Travel class" :options="['Economy', 'Premium Economy', 'Business', 'First']" checked="Economy" />
</x-form.enquiry>
