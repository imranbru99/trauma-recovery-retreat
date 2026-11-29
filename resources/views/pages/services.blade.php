@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Anchora provides intake briefs, grounding-match desks, sanctuary calendar stacks, care kit routing, lodging logistics, and stay-week support across Santa Fe trauma recovery corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','https://images.unsplash.com/photo-1470229722913-7c0e2dfb8e87?auto=format&fit=crop&w=1600&q=80'],
                ['grounding-match-desk','Grounding Match Desk','https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1600&q=80'],
                ['sanctuary-calendar','Sanctuary Calendar','https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1600&q=80'],
                ['care-kit-routing','Care Kit Routing','https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=1600&q=80'],
                ['sanctuary-lodging','Sanctuary Lodging','https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80'],
                ['stay-week-support','Stay-Week Support','https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
