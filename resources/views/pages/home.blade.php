@extends('layouts.app')

@section('title', 'Ledgercrest Private Voyages')
@section('meta_description', 'Boston private travel with client boards, villa windows, and suite holds on one chart - not a brochure that loses the next discreet transfer.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ledgercrest<br>Private Voyages</h1>
        <p>Boston private travel with client boards, villa windows, and suite holds on one chart - not a brochure that loses the next discreet transfer.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a private voyage</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse voyage services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ledgercrest provides client briefs, villa-match desks, voyage itinerary stacks, kit packet routing, suite lodging logistics, and voyage-week support across Boston private-banking corridors.</p>
        <div class="grid-3">
            @foreach([
                ['client-brief','Client Brief','Goals and privacy band first.','https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1600&q=80'],
                ['villa-match-desk','Villa Match Desk','Protocol notes before tickets.','https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1600&q=80'],
                ['voyage-itinerary','Voyage Itinerary','Days through last suite morning.','https://images.unsplash.com/photo-1600607687644-c7171b42498f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Boston wealth desks choose Ledgercrest</h2>
        <p class="lede">A private-banking travel desk that treats client briefs, villa desks, and suite logistics as one continuum advisors can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Client boards that stick</h3>
                <p>Villa notes and suite windows live with the voyage.</p>
            </div>
            <div class="panel">
                <h3>Villa windows that do not drift</h3>
                <p>Private holds sit beside transfer maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run private travel ops</h3>
                <p>Voyages, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ledgercrest ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>11</strong> Voyages in pipeline</div>
                    <div class="metric"><strong>$2.1M</strong> Booking pipeline</div>
                    <div class="metric"><strong>5</strong> Open brief slots</div>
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
