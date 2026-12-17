@props(['property', 'index' => 0])

<article class="property-card" data-tilt style="--i:{{ $index }}">
    <div class="card-photo">
        <img src="{{ asset($property['image']) }}" alt="{{ $property['title'] }}" loading="lazy">
        <span class="tag {{ $property['deal_type'] }}">{{ $property['deal_type_label'] }}</span>
        <span class="photo-count">{{ $property['photo_count'] }} عکس</span>
    </div>
    <div class="card-body">
        <h3>{{ $property['title'] }}</h3>
        <div class="location">{{ $property['location'] }}</div>
        <div class="specs">
            <span>{{ $property['area'] !== null ? $property['area'].' '.$property['area_unit_label'] : '?' }}</span>
            <span>{{ $property['rooms'] }} اتاق</span>
            <span>منزل {{ $property['floors'] }}</span>
        </div>
        <div class="card-features">
            @foreach(array_slice($property['features'], 0, 3) as $feature)
                <span>{{ $feature }}</span>
            @endforeach
        </div>
        <div class="card-utilities">
            <span>{{ $property['bathrooms'] }} حمام</span>
            <span>{{ $property['toilets'] }} تشناب</span>
            <span>قباله {{ $property['deed_type'] }}</span>
        </div>
        <div class="card-foot">
            <div class="price">
                {{ $property['price'] }} افغانی
                <small>{{ $property['price_note'] }}</small>
            </div>
            <a class="more" href="{{ route('properties.show', $property['id']) }}" wire:navigate>جزئیات</a>
        </div>
    </div>
</article>
