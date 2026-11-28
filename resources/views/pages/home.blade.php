@extends('layouts.app')

@section('title', 'Threadhaven Atelier')
@section('meta_description', 'Capsule collections, careful alterations, and quiet styling rooms for Portland wardrobes — a boutique that tracks stock, fittings, and invoices without the chaos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Threadhaven<br>Atelier</h1>
        <p>Capsule collections, careful alterations, and quiet styling rooms for Portland wardrobes — a boutique that tracks stock, fittings, and invoices without the chaos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a styling session</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse boutique services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Threadhaven offers personal styling, alterations, wardrobe edits, bridal party looks, and private shopping hours across metro Portland.</p>
        <div class="grid-3">
            @foreach([
                ['personal-styling','Personal Styling','Looks pulled from curated stock.','https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1600&q=80'],
                ['alterations-hemming','Alterations','Hems and take-ins with the sale.','https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1600&q=80'],
                ['wardrobe-edit','Wardrobe Edit','Keep what earns the hanger.','https://images.unsplash.com/photo-1558769132-cb1aea458c5e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland shops Threadhaven</h2>
        <p class="lede">A clothing boutique that treats fit notes and inventory as seriously as the rack — so your look lands the first time.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Curated racks</h3>
                <p>Seasonal edits of ready-to-wear with honest size runs and fabric notes.</p>
            </div>
            <div class="panel">
                <h3>Fit first</h3>
                <p>Alterations and hemming booked beside the sale, not as an afterthought.</p>
            </div>
            <div class="panel">
                <h3>ERP-run floor</h3>
                <p>SKU counts, fittings, and invoices stay in one stack for the floor team.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Threadhaven ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>186</strong> SKUs active</div>
                    <div class="metric"><strong>$48k</strong> Pipeline</div>
                    <div class="metric"><strong>12</strong> Fittings</div>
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
