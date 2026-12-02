@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Eventcrest offers Event Planning Skills Diagnostic, Budget & Logistics Coaching, Vendor Contract Literacy Block, Las Vegas Blvd Production Lab, Event Operations Cohort, and Venue Producer Progress Review across Las Vegas, Strip, Downtown, Summerlin & Clark County.</p>
        <div class="grid-3">
            @foreach([
                ['event-planning-skills-diagnostic','Event Planning Skills Diagnostic','https://images.unsplash.com/photo-1540575467067-177ad11ccc51?auto=format&fit=crop&w=1600&q=80'],
                ['budget-logistics-coaching','Budget & Logistics Coaching','https://images.unsplash.com/photo-1511578176280-a33e8f4de1cc?auto=format&fit=crop&w=1600&q=80'],
                ['vendor-contract-literacy-block','Vendor Contract Literacy Block','https://images.unsplash.com/photo-1505236850449-0caba26a9d4a?auto=format&fit=crop&w=1600&q=80'],
                ['las-vegas-blvd-production-lab','Las Vegas Blvd Production Lab','https://images.unsplash.com/photo-1519167758481-83f5508c43af?auto=format&fit=crop&w=1600&q=80'],
                ['event-operations-cohort','Event Operations Cohort','https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1600&q=80'],
                ['venue-producer-progress-review','Venue Producer Progress Review','https://images.unsplash.com/photo-1501281668745-f7b579bb3598?auto=format&fit=crop&w=1600&q=80'],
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
