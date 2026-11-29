@extends('layouts.app')

@section('title', 'Veilspan Stargaze Tours')
@section('meta_description', 'Flagstaff stargazing with veil boards, lodge windows, and sky holds on one chart - not an itinerary that loses the next clear night.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Veilspan<br>Stargaze Tours</h1>
        <p>Flagstaff stargazing with veil boards, lodge windows, and sky holds on one chart - not an itinerary that loses the next clear night.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a stargazing tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse stargaze services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Veilspan provides veil briefs, lodge-match desks, sky stacks, kit routing, transfer logistics, and trip-week support across Flagstaff stargazing corridors.</p>
        <div class="grid-3">
            @foreach([
                ['veil-brief','Veil Brief','Regions and dates first.','https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1600&q=80'],
                ['lodge-match-desk','Lodge Match Desk','Bortle notes before tickets.','https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1600&q=80'],
                ['sky-stack','Sky Stack','Nights through last constellation evening.','https://images.unsplash.com/photo-1482192505345-5655af888cc4?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Flagstaff travelers choose Veilspan</h2>
        <p class="lede">A stargazing tour operator that treats veil briefs, lodge desks, and sky logistics as one continuum travelers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Veil boards that stick</h3>
                <p>Lodge notes and sky nights live with the tour.</p>
            </div>
            <div class="panel">
                <h3>Sky windows that do not drift</h3>
                <p>Viewing holds sit beside transfer maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run stargaze ops</h3>
                <p>Tours, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Veilspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Stargaze tours in pipeline</div>
                    <div class="metric"><strong>$540k</strong> Booking pipeline</div>
                    <div class="metric"><strong>12</strong> Open brief slots</div>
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
