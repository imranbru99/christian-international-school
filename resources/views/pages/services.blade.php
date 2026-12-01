@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Faithbridge offers Enrollment Skills Diagnostic, Math Coaching, Scripture & Reading Fluency, Homework Lab, Small-Group Cohort, and Parent Progress Review across Manila, Makati, Taguig, Quezon City & Metro Manila.</p>
        <div class="grid-3">
            @foreach([
                ['enrollment-skills-diagnostic','Enrollment Skills Diagnostic','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
                ['math-coaching','Math Coaching','https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80'],
                ['scripture-reading-fluency','Scripture & Reading Fluency','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['homework-lab','Homework Lab','https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80'],
                ['small-group-cohort','Small-Group Cohort','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['parent-progress-review','Parent Progress Review','https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80'],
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
