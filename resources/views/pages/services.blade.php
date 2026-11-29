@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ledgercrest provides client briefs, villa-match desks, voyage itinerary stacks, kit packet routing, suite lodging logistics, and voyage-week support across Boston private-banking corridors.</p>
        <div class="grid-3">
            @foreach([
                ['client-brief','Client Brief','https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1600&q=80'],
                ['villa-match-desk','Villa Match Desk','https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1600&q=80'],
                ['voyage-itinerary','Voyage Itinerary','https://images.unsplash.com/photo-1600607687644-c7171b42498f?auto=format&fit=crop&w=1600&q=80'],
                ['kit-packet','Kit Packet','https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=1600&q=80'],
                ['suite-lodging','Suite Lodging','https://images.unsplash.com/photo-1516483630614-a8eafdfadb0e?auto=format&fit=crop&w=1600&q=80'],
                ['voyage-week-support','Voyage-Week Support','https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1600&q=80'],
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
