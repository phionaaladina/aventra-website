{{-- "Who you might meet": round animal photos with where to see them (home wildlife section and safaris page) --}}
@php
    $animals = [
        ['Mountain gorillas', 'Bwindi Impenetrable Forest', 'mountain-gorilla-in-the-lush-forests-of-western-ug.jpg', 'Mountain gorilla in a lush green forest'],
        ['Hippos', 'Kazinga Channel, Queen Elizabeth', 'hippo.jpg', 'Hippo walking beside its calf at the water’s edge'],
        ['Rothschild’s giraffes', 'Murchison Falls National Park', 'girafee.jpg', 'Group of giraffes standing together in green bush'],
        ['Grey crowned cranes', 'Uganda’s national bird', 'crane.jpg', 'Two grey crowned cranes facing each other'],
    ];
@endphp
<div class="animal-strip">
    <p class="animal-strip-title">Who you might meet</p>
    <ul class="animal-list">
        @foreach ($animals as [$name, $place, $image, $alt])
            <li class="animal-item">
                <img class="animal-photo" loading="lazy" alt="{{ $alt }}" src="{{ asset('images/'.$image) }}">
                <span>
                    <strong class="animal-name">{{ $name }}</strong>
                    <span class="animal-place">{{ $place }}</span>
                </span>
            </li>
        @endforeach
    </ul>
</div>
