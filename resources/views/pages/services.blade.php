@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Menorahintl offers Hebrew Skills Diagnostic, Math Coaching, Hebrew & Reading Fluency, Homework Lab, Small-Group Cohort, and Parent Progress Review across Tel Aviv, Ramat Aviv, Herzliya, Jaffa & Gush Dan.</p>
        <div class="grid-3">
            @foreach([
                ['hebrew-skills-diagnostic','Hebrew Skills Diagnostic','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['math-coaching','Math Coaching','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['hebrew-reading-fluency','Hebrew & Reading Fluency','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['homework-lab','Homework Lab','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['small-group-cohort','Small-Group Cohort','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['parent-progress-review','Parent Progress Review','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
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
