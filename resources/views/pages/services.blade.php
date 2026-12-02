@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Polisciforge offers Political Science Skills Diagnostic, Polling & Data Coaching, Constitutional Literacy Block, Nassau Hall Policy Lab, Political Science Cohort, and Faculty Mentor Progress Review across Princeton, West Windsor, Lawrenceville, Trenton & Mercer County.</p>
        <div class="grid-3">
            @foreach([
                ['political-science-skills-diagnostic','Political Science Skills Diagnostic','https://images.unsplash.com/photo-1573497013632-00c7dfda49ee?auto=format&fit=crop&w=1600&q=80'],
                ['polling-data-coaching','Polling & Data Coaching','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['constitutional-literacy-block','Constitutional Literacy Block','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
                ['nassau-hall-policy-lab','Nassau Hall Policy Lab','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['political-science-cohort','Political Science Cohort','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-mentor-progress-review','Faculty Mentor Progress Review','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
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
