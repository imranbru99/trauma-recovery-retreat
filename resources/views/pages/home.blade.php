@extends('layouts.app')

@section('title', 'Anchora Trauma Sanctuaries')
@section('meta_description', 'Santa Fe trauma recovery retreats with grounding boards, lodging windows, and steady holds on one chart - not a brochure that loses the next circle slot.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Anchora<br>Trauma Sanctuaries</h1>
        <p>Santa Fe trauma recovery retreats with grounding boards, lodging windows, and steady holds on one chart - not a brochure that loses the next circle slot.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a sanctuary stay</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse sanctuary services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Anchora provides intake briefs, grounding-match desks, sanctuary calendar stacks, care kit routing, lodging logistics, and stay-week support across Santa Fe trauma recovery corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','Goals and dates first.','https://images.unsplash.com/photo-1470229722913-7c0e2dfb8e87?auto=format&fit=crop&w=1600&q=80'],
                ['grounding-match-desk','Grounding Match Desk','Circle notes before arrival.','https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1600&q=80'],
                ['sanctuary-calendar','Sanctuary Calendar','Days through last steady morning.','https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Santa Fe guests choose Anchora</h2>
        <p class="lede">A trauma recovery retreat that treats intake briefs, grounding desks, and lodging logistics as one continuum guests can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Grounding boards that stick</h3>
                <p>Circle notes and quiet windows live with the stay.</p>
            </div>
            <div class="panel">
                <h3>Lodging windows that do not drift</h3>
                <p>Room holds sit beside session maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run sanctuary ops</h3>
                <p>Stays, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Anchora ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Sanctuary stays in pipeline</div>
                    <div class="metric"><strong>$690k</strong> Booking pipeline</div>
                    <div class="metric"><strong>7</strong> Open intake slots</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
