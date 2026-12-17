{{-- "Who you might meet": round animal photos with where to see them (home wildlife section and safaris page), from Site-wide settings --}}
<div class="animal-strip">
    <ul class="animal-list">
        @foreach ($site->items('animals', 'items') as $animal)
            <li class="animal-item">
                <img class="animal-photo" loading="lazy" alt="{{ $animal['alt'] ?? '' }}" {{ \App\Cms\WebPhoto::attributes($animal['image'], 'small') }}{{ \App\Cms\Media::style($animal, 'image') }}>
                <span>
                    <strong class="animal-name">{{ $animal['name'] }}</strong>
                    <span class="animal-place">{{ $animal['place'] }}</span>
                </span>
            </li>
        @endforeach
    </ul>
</div>
